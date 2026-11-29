<?php
session_start();
require __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT CUST_ID, CUST_PASSWORD FROM CUSTOMER WHERE CUST_EMAIL = ?');
    $stmt->execute([$_POST['email']]);
    $customer = $stmt->fetch();

    if ($customer && password_verify($_POST['password'], $customer['CUST_PASSWORD'])) {
        session_regenerate_id(true);
        $_SESSION['id']   = $customer['CUST_ID'];
        $_SESSION['role'] = 'customer';
        header('Location: home.php');
        exit;
    }
    $error = 'Incorrect email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login</title>
</head>
<body>
    <?php if ($error): ?><p><?= $error ?></p><?php endif; ?>
    <form method="post">
        <label for="email">Email</label>
        <input type="email" id="email" name="email">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <button type="submit">Sign in</button>
    </form>
</body>
</html>
