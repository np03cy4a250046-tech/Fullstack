<?php /* Shared top of the page for add.php, edit.php and delete.php. Set $pageTitle first. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($pageTitle ?? 'StudyHub') ?> - StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>StudyHub</h1>
        <p>Your gateway to smarter learning.</p>
    </header>

    <nav>
        <ul>
            <li><a href="index.php#home">Home</a></li>
            <li><a href="index.php#courses">Courses</a></li>
            <li><a href="index.php#resources">Resources</a></li>
            <li><a href="index.php#study-tips">Study tips</a></li>
            <li><a href="index.php#about">About</a></li>
        </ul>
    </nav>

    <main>
