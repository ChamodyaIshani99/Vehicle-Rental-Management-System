
<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $name  = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid name and email.';
    } elseif (!preg_match('/^0\d{9}$/', $phone)) {
        $error = 'Phone number must have 10 digits.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password needs at least 6 characters.';
    } elseif ($pass !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (query(
        "SELECT id FROM users WHERE email = ?",
        [$email]
    )->num_rows > 0) {
        $error = 'This email is already registered.';
    } else {
        query(
            "INSERT INTO users (name, email, phone, password)
             VALUES (?, ?, ?, ?)",
            [
                $name,
                $email,
                $phone,
                password_hash($pass, PASSWORD_DEFAULT)
            ]
        );

        flash('Registration successful! Please login to continue.');

        redirect('login.php');
    }
}

page_header('Create Account');
?>

<section class="auth-section">
    <div class="auth-card register-card">

        <div class="auth-heading">
            <div class="auth-icon">🚗</div>

            <h2>Create Your Account</h2>

            <p>
                Join DriveNow and find your perfect ride.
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
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="<?= e($_POST['name'] ?? '') ?>"
                    autocomplete="name"
                    required
                >
            </div>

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
                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    placeholder="07XXXXXXXX"
                    value="<?= e($_POST['phone'] ?? '') ?>"
                    pattern="0[0-9]{9}"
                    maxlength="10"
                    autocomplete="tel"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="6"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm">Confirm Password</label>

                <input
                    type="password"
                    id="confirm"
                    name="confirm"
                    placeholder="Confirm your password"
                    minlength="6"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="auth-submit">
                Create Account →
            </button>

        </form>

        <div class="auth-divider">
            <span>OR</span>
        </div>

        <p class="auth-switch">
            Already have an account?

            <a href="login.php">Login here</a>
        </p>

        <a href="index.php" class="back-home">
            ← Back to Home
        </a>

    </div>
</section>

<?php page_footer(); ?>
