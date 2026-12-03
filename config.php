<?php
session_start();
date_default_timezone_set('Asia/Colombo');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('127.0.0.1', 'root', '', 'vehicle_rental', 3307);
$db->set_charset('utf8mb4');
const TYPES = ['Car', 'Van', 'SUV', 'Bike'];

function query($sql, $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params ?: null);
    return $stmt->get_result();
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header("Location: $url"); exit; }
function flash($msg) { $_SESSION['flash'] = $msg; }
function csrf_field() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) die('Invalid request. Please go back and refresh.');
}
function require_login() { if (empty($_SESSION['user'])) redirect('login.php'); }
function require_admin() {
    require_login();
    if ($_SESSION['user']['role'] !== 'admin') die('Access denied');
}
function valid_date($d) {
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}
function is_booked($vehicleId, $from, $to) {
    return query("SELECT id FROM bookings WHERE vehicle_id=? AND status='approved'
                  AND pickup_date<=? AND return_date>=?", [$vehicleId, $to, $from])->num_rows > 0;
}
function page_header($title) {
    $u = $_SESSION['user'] ?? null; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101b2d">
  <title><?= e($title) ?> | DriveNow</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="nav-inner">
    <a class="brand" href="index.php"><span class="brand-mark">🚘</span> DriveNow</a>
    <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="nav-links" id="mainNav">
      <a href="index.php">Explore Vehicles</a>
      <?php if ($u): ?>
    <a href="profile.php">My Profile</a>
    <a href="history.php">My Bookings</a>
        <?php if ($u['role'] === 'admin'): ?>
          <a href="admin_dashboard.php">Dashboard</a>
          <a href="admin_vehicles.php">Manage Vehicles</a>
          <a href="admin_bookings.php">Manage Bookings</a>
          <a href="admin_customers.php">Manage Customers</a>
        <?php endif; ?>
      <?php endif; ?>
    </nav>
    <div class="nav-actions">
      <?php if ($u): ?>
        <span class="nav-user">Hi, <?= e($u['name']) ?></span>
        <a class="btn btn-secondary" href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php" class="nav-user">Log in</a>
        <a class="btn" href="register.php">Create account</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="flash"><?= e($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif;
}
function page_footer() { echo '</main><script src="assets/script.js"></script></body></html>'; }
