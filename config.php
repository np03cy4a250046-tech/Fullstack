<?php

if (PHP_SAPI === 'cli-server') {
  
    $host = '127.0.0.1;port=3307';
} else {
   
    $host = 'localhost';
}

$pdo = new PDO(
    "mysql:host=$host;dbname=np03cy4a250046;charset=utf8mb4",
    'np03cy4a250046',
    '6mgZM5WqNAzdR4',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);
