<?php
session_start();
require __DIR__ . '/../db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT ADMIN_ID, ADMIN_PASSWORD FROM ADMIN WHERE ADMIN_USERNAME = ?');
    $stmt->execute([$_POST['username']]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'], $admin['ADMIN_PASSWORD'])) {
        session_regenerate_id(true);
        $_SESSION['id']   = $admin['ADMIN_ID'];
        $_SESSION['role'] = 'admin';
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
</head>
<body>
    <?php if ($error): ?><p><?= $error ?></p><?php endif; ?>
    <form method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <button type="submit">Sign in</button>
    </form>
</body>
</html>
