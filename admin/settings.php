<?php
require_once __DIR__ . '/include/auth.php';

$activePage = 'settings';

$successMsg = '';
$errorMsg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = trim($_POST['current_password'] ?? '');
    $newPassword     = trim($_POST['new_password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errorMsg = 'Please fill in all fields.';
    } elseif (strlen($newPassword) < 6) {
        $errorMsg = 'New password must be at least 6 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $errorMsg = 'New password and confirm password do not match.';
    } else {
        $stmt = $conn->prepare('SELECT password FROM admin_users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $_SESSION['admin_id']);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$admin || !password_verify($currentPassword, $admin['password'])) {
            $errorMsg = 'Current password is incorrect.';
        } else {
            $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
            $update = $conn->prepare('UPDATE admin_users SET password = ? WHERE id = ?');
            $update->bind_param('si', $newHash, $_SESSION['admin_id']);
            $update->execute();
            $update->close();

            $successMsg = 'Password updated successfully.';
        }
    }
}

include __DIR__ . '/include/header.php';
?>

<div class="admin-topbar">
    <h2 class="m-0" style="font-size:22px; font-weight:700; color:#232323;">Settings</h2>
</div>

<div class="admin-card" style="max-width:480px;">
    <h5 class="mb-4" style="font-weight:700; color:#232323;">Change Password</h5>

    <?php if ($successMsg): ?>
        <div class="alert alert-success py-2 small"><?php echo htmlspecialchars($successMsg); ?></div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
        <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($errorMsg); ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" required minlength="6">
        </div>
        <div class="mb-4">
            <label class="form-label">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="6">
        </div>
        <button type="submit" class="btn" style="background-color:#f5821f; color:#ffffff; font-weight:600;">
            Update Password
        </button>
    </form>
</div>

<?php include __DIR__ . '/include/footer.php'; ?>
