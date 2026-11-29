<?php
// XAMPP defaults: user "root", no password
$pdo = new PDO('mysql:host=localhost;dbname=reservations;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
