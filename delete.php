<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Fetch the record first: we need its image filename after the DELETE.
$stmt = $pdo->prepare('SELECT * FROM course WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    $pageTitle = 'Course not found';
    require __DIR__ . '/header.php';
    echo '<section><h2>Course not found</h2><p><a href="index.php">Back to courses</a></p></section>';
    require __DIR__ . '/footer.php';
    exit;
}

$resourceCount = $pdo->prepare('SELECT COUNT(*) FROM resource WHERE course_id = :id');
$resourceCount->execute(['id' => $id]);
$resourceCount = (int) $resourceCount->fetchColumn();

$errors = [];

// Deleting changes data, so it only happens on POST (never from a plain link).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        // resource.course_id is a foreign key, so its resources must go first
        $pdo->prepare('DELETE FROM resource WHERE course_id = :id')->execute(['id' => $id]);
        $pdo->prepare('DELETE FROM course WHERE course_id = :id')->execute(['id' => $id]);
        $pdo->commit();

        // Run after the DELETE: remove the uploaded file (never touches images/ seed files)
        if (!empty($record['image'])) {
            $path = __DIR__ . '/uploads/' . basename($record['image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        $errors[] = 'The course could not be deleted. Please try again.';
    }
}

$pageTitle = 'Delete course';
require __DIR__ . '/header.php';
?>
        <section>
            <h2>Delete course</h2>

            <?php if ($errors): ?>
                <div class="errors" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <p>Are you sure you want to delete <strong><?= e($record['title']) ?></strong>?
               <?php if ($resourceCount > 0): ?>
                   Its <?= $resourceCount ?> resource<?= $resourceCount === 1 ? '' : 's' ?> will be deleted too.
               <?php endif; ?>
               This cannot be undone.</p>

            <form method="post" class="crud-form">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <button type="submit" class="danger">Yes, delete</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>
<?php require __DIR__ . '/footer.php'; ?>
