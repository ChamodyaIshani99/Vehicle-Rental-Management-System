<?php
require 'config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$v = query("SELECT * FROM vehicles WHERE id=? AND status='available'", [$id])->fetch_assoc();
if (!$v) { flash('Vehicle not available.'); redirect('index.php'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $from = $_POST['pickup'] ?? '';
    $to   = $_POST['return'] ?? '';
    if (!valid_date($from) || !valid_date($to)) $error = 'Select both dates.';
    elseif ($from < date('Y-m-d') || $to < $from) $error = 'Invalid date range.';
    elseif (is_booked($id, $from, $to)) $error = 'This vehicle is already booked for those dates.';
    else {
        $days  = max(1, (new DateTime($from))->diff(new DateTime($to))->days);
        $total = $days * $v['price_per_day'];
        query("INSERT INTO bookings (user_id,vehicle_id,pickup_date,return_date,total_cost)
               VALUES (?,?,?,?,?)", [$_SESSION['user']['id'], $id, $from, $to, $total]);
        flash('Booking sent. Waiting for admin approval.');
        redirect('history.php');
    }
}
$booked = query("SELECT pickup_date,return_date FROM bookings
                 WHERE vehicle_id=? AND status='approved' AND return_date>=CURDATE()
                 ORDER BY pickup_date", [$id]);
page_header('Book'); ?>
<form method="post" class="box" id="bookForm" data-price="<?= $v['price_per_day'] ?>">
  <h2>Book <?= e($v['name']) ?></h2>
  <p class="price">Rs. <?= number_format($v['price_per_day'], 2) ?> / day</p>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <?= csrf_field() ?>
  <label>Pickup date <input type="date" name="pickup" id="pickup" min="<?= date('Y-m-d') ?>" required></label>
  <label>Return date <input type="date" name="return" id="return" min="<?= date('Y-m-d') ?>" required></label>
  <div id="cost">Select dates to see the cost.</div>
  <button>Confirm Booking</button>
  <?php if ($booked->num_rows): ?>
    <h4>Already booked</h4>
    <ul>
      <?php foreach ($booked as $b): ?>
        <li><?= $b['pickup_date'] ?> to <?= $b['return_date'] ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</form>
<?php page_footer();
