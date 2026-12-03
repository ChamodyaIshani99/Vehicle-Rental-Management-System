<?php
require 'config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)$_POST['id'];
    $action = $_POST['action'] ?? '';
    $db->begin_transaction();
    $b = query("SELECT * FROM bookings WHERE id=? FOR UPDATE", [$id])->fetch_assoc();
    if ($b && $action === 'approved' && $b['status'] === 'pending') {
        query("SELECT id FROM vehicles WHERE id=? FOR UPDATE", [$b['vehicle_id']]);
        if (is_booked($b['vehicle_id'], $b['pickup_date'], $b['return_date'])) {
            flash('Cannot approve: dates overlap an approved booking.');
        } else {
            query("UPDATE bookings SET status='approved' WHERE id=?", [$id]);
            flash('Booking approved.');
        }
    } elseif ($b && $action === 'rejected' && $b['status'] === 'pending') {
        query("UPDATE bookings SET status='rejected' WHERE id=?", [$id]);
        flash('Booking rejected.');
    } elseif ($b && $action === 'completed' && $b['status'] === 'approved') {
        query("UPDATE bookings SET status='completed' WHERE id=?", [$id]);
        flash('Vehicle returned. Booking completed.');
    }
    $db->commit();
    redirect('admin_bookings.php');
}
$rows = query("SELECT b.*, v.name AS vehicle, u.name AS customer, u.phone
               FROM bookings b
               JOIN vehicles v ON v.id=b.vehicle_id
               JOIN users u ON u.id=b.user_id
               ORDER BY b.status='pending' DESC, b.id DESC");
page_header('Manage Bookings'); ?>
<h1>Booking Requests</h1>
<div class="table-wrap"><table>
  <tr><th>#</th><th>Customer</th><th>Vehicle</th><th>Dates</th><th>Cost</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($rows as $b): ?>
  <tr>
    <td><?= $b['id'] ?></td>
    <td><?= e($b['customer']) ?><br><small><?= e($b['phone']) ?></small></td>
    <td><?= e($b['vehicle']) ?></td>
    <td><?= $b['pickup_date'] ?> → <?= $b['return_date'] ?></td>
    <td><?= number_format($b['total_cost'], 2) ?></td>
    <td><span class="status <?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
    <td>
      <form method="post" class="actions">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $b['id'] ?>">
        <?php if ($b['status'] === 'pending'): ?>
          <button name="action" value="approved">Approve</button>
          <button name="action" value="rejected" class="danger">Reject</button>
        <?php elseif ($b['status'] === 'approved'): ?>
          <button name="action" value="completed">Mark Returned</button>
        <?php endif; ?>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php page_footer();
