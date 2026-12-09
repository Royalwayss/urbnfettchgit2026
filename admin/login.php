<?php
session_start();
require_once __DIR__ . '/include/db.php';

if (!empty($_SESSION['admin_id'])) {
    echo '<script>window.location.href="index.php";</script>';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password FROM admin_users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            echo '<script>window.location.href="index.php";</script>';
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - URBNFETTCH</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #1f2937;
        font-family: "Inter", Arial, sans-serif;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-box {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 40px 36px;
        width: 100%;
        max-width: 380px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }
    .login-box h2 {
        font-size: 22px;
        font-weight: 700;
        color: #232323;
        margin-bottom: 4px;
        text-align: center;
    }
    .login-box p.sub {
        text-align: center;
        color: #717580;
        font-size: 14px;
        margin-bottom: 24px;
    }
    .btn-admin-login {
        background-color: #f5821f;
        color: #ffffff;
        font-weight: 600;
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 5px;
    }
    .btn-admin-login:hover {
        background-color: #dd7418;
        color: #ffffff;
    }
</style>
</head>
<body>

<div class="login-box">
    <div class="text-center mb-3">
        <img src="../assets/images/urban/logo.png" alt="URBNFETTCH" style="height:42px; width:auto;">
    </div>
    <h2>Admin Login</h2>
    <p class="sub">URBNFETTCH Admin Panel</p>

    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-admin-login">Login</button>
    </form>
</div>

</body>
</html>
