<?php
require 'config.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['delete'])) {
        try {
            query("DELETE FROM vehicles WHERE id=?", [$id]);
            flash('Vehicle deleted.');
        } catch (mysqli_sql_exception $ex) {
            query("UPDATE vehicles SET status='unavailable' WHERE id=?", [$id]);
            flash('Vehicle has bookings, so it was marked unavailable.');
        }
        redirect('admin_vehicles.php');
    }
    $data = [trim($_POST['name']), $_POST['type'], (int)$_POST['seats'], $_POST['fuel'],
             $_POST['transmission'], (float)$_POST['price'], $_POST['status']];
    if ($data[0] === '' || $data[2] < 1 || $data[5] <= 0) {
        flash('Enter valid vehicle details.');
        redirect('admin_vehicles.php');
    }
    $image = null;
    if (!empty($_FILES['image']['tmp_name'])) {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext || $_FILES['image']['size'] > 2 * 1024 * 1024) {
            flash('Use a JPG, PNG or WEBP image under 2MB.');
            redirect('admin_vehicles.php');
        }
        $image = bin2hex(random_bytes(8)) . ".$ext";
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . "/uploads/$image");
    }
    if ($id) {
        query("UPDATE vehicles SET name=?,type=?,seats=?,fuel=?,transmission=?,price_per_day=?,
               status=?, image=COALESCE(?,image) WHERE id=?", [...$data, $image, $id]);
        flash('Vehicle updated.');
    } else {
        query("INSERT INTO vehicles (name,type,seats,fuel,transmission,price_per_day,status,image)
               VALUES (?,?,?,?,?,?,?,?)", [...$data, $image]);
        flash('Vehicle added.');
    }
    redirect('admin_vehicles.php');
}
$edit = query("SELECT * FROM vehicles WHERE id=?", [(int)($_GET['edit'] ?? 0)])->fetch_assoc();
$list = query("SELECT * FROM vehicles ORDER BY id DESC");
function options($items, $selected) {
    foreach ($items as $i) echo '<option' . ($i === $selected ? ' selected' : '') . ">$i</option>";
}
page_header('Manage Vehicles'); ?>
<form method="post" enctype="multipart/form-data" class="box" action="admin_vehicles.php">
  <h2><?= $edit ? 'Edit' : 'Add' ?> Vehicle</h2>
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
  <input name="name" placeholder="Vehicle name" value="<?= e($edit['name'] ?? '') ?>" required>
  <select name="type"><?php options(TYPES, $edit['type'] ?? ''); ?></select>
  <input type="number" name="seats" min="1" placeholder="Seats" value="<?= e($edit['seats'] ?? '') ?>" required>
  <select name="fuel"><?php options(['Petrol','Diesel','Hybrid','Electric'], $edit['fuel'] ?? ''); ?></select>
  <select name="transmission"><?php options(['Auto','Manual'], $edit['transmission'] ?? ''); ?></select>
  <input type="number" name="price" min="1" step="0.01" placeholder="Price per day" value="<?= e($edit['price_per_day'] ?? '') ?>" required>
  <select name="status"><?php options(['available','unavailable'], $edit['status'] ?? ''); ?></select>
  <input type="file" name="image" accept="image/*">
  <button><?= $edit ? 'Update' : 'Add' ?></button>
  <?php if ($edit): ?><a href="admin_vehicles.php">Cancel edit</a><?php endif; ?>
</form>
<div class="table-wrap"><table>
  <tr><th>Name</th><th>Type</th><th>Seats</th><th>Price/day</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($list as $v): ?>
  <tr>
    <td><?= e($v['name']) ?></td>
    <td><?= e($v['type']) ?></td>
    <td><?= $v['seats'] ?></td>
    <td><?= number_format($v['price_per_day'], 2) ?></td>
    <td><?= e($v['status']) ?></td>
    <td class="actions">
      <a class="btn" href="?edit=<?= $v['id'] ?>">Edit</a>
      <form method="post" data-confirm="Delete this vehicle?">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $v['id'] ?>">
        <button class="danger" name="delete">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php page_footer();
