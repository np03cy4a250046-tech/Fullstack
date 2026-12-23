<?php
ini_set('display_errors', 1);
require 'connect.php';

$first = $_POST['first_name'] ?? '';
$last  = $_POST['last_name'] ?? '';
if ($first && $last) {
    $pdo->prepare('INSERT INTO students (firstname, lastname) VALUES (?, ?)')
        ->execute([$first, $last]);
    echo "Saved " . htmlspecialchars("$first $last");
}
?>
<!DOCTYPE HTML>
<html>  
<body>

<form  method="post">
Name: <input type="text" name="first_name"><br>
Lastname: <input type="text" name="last_name"><br>
<input type="submit">
</form>

</body>
</html>