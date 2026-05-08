<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS courier_db');
    echo 'Database courier_db created or already exists.';
} catch (PDOException $e) {
    echo 'DB Error: ' . $e->getMessage();
}
