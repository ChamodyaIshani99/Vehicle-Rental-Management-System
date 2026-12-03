
<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $user = query(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        )->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'role' => $user['role']
            ];

            redirect(
                $user['role'] === 'admin'
                    ? 'admin_bookings.php'
                    : 'index.php'
            );
        } else {
            $error = 'Incorrect email or password. Please try again.';
        }
    }
}

page_header('Login');
?>

<section class="auth-section">
    <div class="auth-card">

        <div class="auth-heading">
            <div class="auth-icon">🚘</div>

            <h2>Welcome Back!</h2>

            <p>
                Login to continue your journey with DriveNow.
            </p>
        </div>

        <?php if ($error): ?>
            <div class="error auth-message">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="auth-form">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?= e($_POST['email'] ?? '') ?>"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Login to Account →
            </button>

        </form>

        <div class="auth-divider">
            <span>OR</span>
        </div>

        <p class="auth-switch">
            Don't have an account?

            <a href="register.php">Create an account</a>
        </p>

        <a href="index.php" class="back-home">
            ← Back to Home
        </a>

    </div>
</section>

<?php page_footer(); ?>
