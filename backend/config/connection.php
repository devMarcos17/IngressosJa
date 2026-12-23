<?php

$path = __DIR__ . '/../database/database.sqlite';

$conn = new PDO('sqlite:' . $path);

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Fail in connection');
}
