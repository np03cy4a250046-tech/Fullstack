<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/connect.php';

$id = (int) ($_GET['id'] ?? 0);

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

$errors = [];
$values = [
    'title'        => $record['title'],
    'description'  => $record['description'],
    'alt'          => $record['alt'],
    'length_weeks' => $record['length_weeks'],
    'level_id'     => $record['level_id'],
];

$levels   = $pdo->query('SELECT level_id, level_name FROM level ORDER BY level_id')->fetchAll();
$levelIds = array_map('strval', array_column($levels, 'level_id'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt         = trim($_POST['alt'] ?? '');
    $length      = trim($_POST['length_weeks'] ?? '');
    $levelId     = trim($_POST['level_id'] ?? '');

    $values = ['title' => $title, 'description' => $description, 'alt' => $alt,
               'length_weeks' => $length, 'level_id' => $levelId];

    if ($title === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($title) > 100) {
        $errors[] = 'Title must be 100 characters or fewer.';
    }
    if (filter_var($length, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
        $errors[] = 'Length must be a whole number of weeks between 1 and 52.';
    }
    if (!in_array($levelId, $levelIds, true)) {
        $errors[] = 'Please choose a level.';
    }
    if (mb_strlen($alt) > 255) {
        $errors[] = 'Image description must be 255 characters or fewer.';
    }

    // ---- Part 2, Step 2: validate the file ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime      = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---- Part 2, Step 3: update, keep the current image when no new file ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE course
                 SET title = :title,
                     description = :description,
                     alt = :alt,
                     length_weeks = :length_weeks,
                     level_id = :level_id,
                     image = COALESCE(:image, image)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'        => $title,
                'description'  => $description,
                'alt'          => $alt !== '' ? $alt : $title,
                'length_weeks' => (int) $length,
                'level_id'     => (int) $levelId,
                'image'        => $imageFile, // NULL keeps the current image
                'id'           => $id,
            ]);

            // Remove the old file only AFTER the new one is saved (and before we redirect)
            if ($imageFile !== null && !empty($record['image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle    = 'Edit course';
$submitLabel  = 'Save changes';
$currentImage = $record['image'];
require __DIR__ . '/header.php';
?>
        <section>
            <h2>Edit course</h2>
            <?php require __DIR__ . '/course-form.php'; ?>
        </section>
<?php require __DIR__ . '/footer.php'; ?>
