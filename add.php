<?php
require 'connect.php';

$first = trim($_POST['firstname'] ?? '');
$last  = trim($_POST['lastname'] ?? '');

if ($first !== '' && $last !== '') {
    $pdo->prepare('INSERT INTO students (firstname, lastname) VALUES (?, ?)')
        ->execute([$first, $last]);
    header('Location: delete.php');
    exit;
}
?>
<form method="post">
  <input name="firstname" placeholder="Name" required>
  <input name="lastname" placeholder="Last name" required>
  <button>Add</button>
</form>
