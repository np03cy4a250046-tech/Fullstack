<?php
require 'connect.php';

if (isset($_POST['id'])) {
    $pdo->prepare('DELETE FROM students WHERE id = ?')
        ->execute([$_POST['id']]);
    header('Location: delete.php');
    exit;
}

foreach ($pdo->query('SELECT id, firstname, lastname FROM students') as $s):
?>
<form method="post" onsubmit="return confirm('Delete this student?')">
  <?= htmlspecialchars("{$s['firstname']} {$s['lastname']}") ?>
  <button name="id" value="<?= $s['id'] ?>">Delete</button>
</form>
<?php endforeach; ?>
