
<?php
require 'config.php';
require_login();

$userId = $_SESSION['user']['id'];

$error = '';
$passwordError = '';
$passwordSuccess = '';

$user = query(
    "SELECT id, name, email, phone, role FROM users WHERE id = ?",
    [$userId]
)->fetch_assoc();

if (!$user) {
    session_destroy();
    redirect('login.php');
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    check_csrf();

    $action = $_POST['action'] ?? '';

    // UPDATE PERSONAL INFORMATION
    if ($action === 'profile') {

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $phone = trim($_POST['phone'] ?? '');

        if ($name === '') {
            $error = 'Please enter your full name.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (!preg_match('/^0\d{9}$/', $phone)) {
            $error = 'Phone number must have 10 digits.';
        } elseif (query(
            "SELECT id FROM users WHERE email = ? AND id != ?",
            [$email, $userId]
        )->num_rows > 0) {
            $error = 'This email is already used by another account.';
        } else {

            query(
                "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?",
                [$name, $email, $phone, $userId]
            );

            $_SESSION['user']['name'] = $name;

            flash('Your profile has been updated successfully!');
            redirect('profile.php');
        }
    }

    // CHANGE PASSWORD
    elseif ($action === 'password') {

        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $account = query(
            "SELECT password FROM users WHERE id = ?",
            [$userId]
        )->fetch_assoc();

        if (!$account || !password_verify($current, $account['password'])) {
            $passwordError = 'Current password is incorrect.';
        } elseif (strlen($new) < 6) {
            $passwordError = 'New password must contain at least 6 characters.';
        } elseif ($new !== $confirm) {
            $passwordError = 'New passwords do not match.';
        } elseif ($current === $new) {
            $passwordError = 'New password must be different from current password.';
        } else {

            $hashed = password_hash($new, PASSWORD_DEFAULT);

            global $db;

            $stmt = $db->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $stmt->bind_param("si", $hashed, $userId);
            $stmt->execute();

            flash('Your password has been changed successfully!');
            redirect('profile.php');
        }
    }
}

// Refresh user details
$user = query(
    "SELECT id, name, email, phone, role FROM users WHERE id = ?",
    [$userId]
)->fetch_assoc();

page_header('My Profile');
?>

<section class="profile-section">

    <div class="profile-heading">
        <div>
            <span class="section-eyebrow">ACCOUNT SETTINGS</span>
            <h1>My Profile</h1>
            <p>Manage your personal information and account details.</p>
        </div>
    </div>

    <div class="profile-layout">

        <!-- PROFILE SIDEBAR -->
        <aside class="profile-sidebar">

            <div class="profile-avatar">
                <?= e(strtoupper(substr($user['name'], 0, 1))) ?>
            </div>

            <h3><?= e($user['name']) ?></h3>

            <p><?= e($user['email']) ?></p>

            <span class="profile-role">
                <?= e(ucfirst($user['role'])) ?> Account
            </span>

            <div class="profile-menu">

                <a href="profile.php" class="active">
                    <span>👤</span> My Profile
                </a>

                <a href="history.php">
                    <span>📋</span> My Bookings
                </a>

                <a href="index.php">
                    <span>🚘</span> Explore Vehicles
                </a>

                <a href="logout.php">
                    <span>↪</span> Logout
                </a>

            </div>

        </aside>

        <!-- PROFILE CONTENT -->
        <div class="profile-content">

            <!-- PERSONAL INFORMATION -->
            <div class="profile-card">

                <div class="profile-card-heading">
                    <div>
                        <h2>Personal Information</h2>
                        <p>Update your account information below.</p>
                    </div>

                    <span class="profile-card-icon">✎</span>
                </div>

                <?php if ($error): ?>
                    <div class="error profile-message">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="profile-form">

                    <?= csrf_field() ?>

                    <input type="hidden" name="action" value="profile">

                    <div class="form-group">
                        <label for="name">Full Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?= e($user['name']) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($user['email']) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?= e($user['phone']) ?>"
                            pattern="0[0-9]{9}"
                            maxlength="10"
                            required
                        >
                    </div>

                    <div class="profile-form-actions">

                        <button type="submit" class="auth-submit">
                            Save Changes →
                        </button>

                        <a href="index.php" class="profile-cancel">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

            <!-- SECURITY SETTINGS -->
            <div class="profile-card">

                <div class="profile-card-heading">
                    <div>
                        <h2>Security Settings</h2>
                        <p>Keep your account secure by updating your password.</p>
                    </div>

                    <span class="profile-card-icon">🔒</span>
                </div>

                <?php if ($passwordError): ?>
                    <div class="error profile-message">
                        <?= e($passwordError) ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="profile-form">

                    <?= csrf_field() ?>

                    <input type="hidden" name="action" value="password">

                    <div class="form-group">
                        <label for="current_password">
                            Current Password
                        </label>

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            placeholder="Enter current password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="new_password">
                            New Password
                        </label>

                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            placeholder="Enter new password"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Confirm new password"
                            minlength="6"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="profile-form-actions">

                        <button type="submit" class="auth-submit">
                            Update Password →
                        </button>

                    </div>

                </form>

            </div>

            <!-- SECURITY INFORMATION -->
            <div class="profile-info">
                <span>🔒</span>

                <div>
                    <strong>Your account is secure</strong>
                    <p>
                        Your personal information and password are
                        protected. Never share your password with others.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

<?php page_footer(); ?>
