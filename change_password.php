<?php
require 'config.php';
require_login();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $uid = $_SESSION['user']['id'];

    $user = query(
        "SELECT password FROM users WHERE id=?",
        [$uid]
    )->fetch_assoc();

    if (!password_verify($current, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($new) < 6) {
        $error = 'New password must contain at least 6 characters.';
    } elseif ($new !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        global $db;

        $hashed = password_hash($new, PASSWORD_DEFAULT);

        $stmt = $db->prepare(
            "UPDATE users SET password=? WHERE id=?"
        );

        $stmt->bind_param("si", $hashed, $uid);
        $stmt->execute();

        $success = 'Password updated successfully.';
    }
}

page_header('Change Password');
?>

<div class="box">
    <h2>Change Password</h2>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= e($success) ?></p>
    <?php endif; ?>

    <form method="post">
        <?= csrf_field() ?>

        <label>Current Password</label>
        <input type="password"
               name="current_password" required>

        <label>New Password</label>
        <input type="password"
               name="new_password"
               minlength="6" required>

        <label>Confirm New Password</label>
        <input type="password"
               name="confirm_password"
               minlength="6" required>

        <button type="submit">
            Update Password
        </button>
    </form>
</div>

<?php page_footer(); ?>