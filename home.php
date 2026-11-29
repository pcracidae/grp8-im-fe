<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'customer') { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
    <p>Signed in as customer <?= htmlspecialchars($_SESSION['id']) ?>.</p>
</body>
</html>
