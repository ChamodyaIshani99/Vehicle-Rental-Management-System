
<?php
require 'config.php';
require_admin();

// Dashboard statistics
$totalVehicles = query(
    "SELECT COUNT(*) AS total FROM vehicles"
)->fetch_assoc()['total'];

$totalBookings = query(
    "SELECT COUNT(*) AS total FROM bookings"
)->fetch_assoc()['total'];

$pendingBookings = query(
    "SELECT COUNT(*) AS total FROM bookings WHERE status='pending'"
)->fetch_assoc()['total'];

$approvedBookings = query(
    "SELECT COUNT(*) AS total FROM bookings WHERE status='approved'"
)->fetch_assoc()['total'];

$completedBookings = query(
    "SELECT COUNT(*) AS total FROM bookings WHERE status='completed'"
)->fetch_assoc()['total'];

$totalCustomers = query(
    "SELECT COUNT(*) AS total FROM users WHERE role='customer'"
)->fetch_assoc()['total'];

// Revenue from completed bookings
$revenue = query(
    "SELECT COALESCE(SUM(total_cost), 0) AS total
     FROM bookings WHERE status='completed'"
)->fetch_assoc()['total'];

// Recent bookings
$recentBookings = query(
    "SELECT b.*, v.name AS vehicle, u.name AS customer
     FROM bookings b
     JOIN vehicles v ON v.id = b.vehicle_id
     JOIN users u ON u.id = b.user_id
     ORDER BY b.id DESC
     LIMIT 5"
);

page_header('Admin Dashboard');
?>

<div class="dashboard-container">

    <div class="dashboard-heading">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Welcome back! Here's your rental business overview.</p>
        </div>
    </div>

    <div class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-icon">🚗</div>
            <h3>Total Vehicles</h3>
            <p><?= $totalVehicles ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <h3>Total Bookings</h3>
            <p><?= $totalBookings ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <h3>Pending Bookings</h3>
            <p><?= $pendingBookings ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <h3>Approved Bookings</h3>
            <p><?= $approvedBookings ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🏁</div>
            <h3>Completed Bookings</h3>
            <p><?= $completedBookings ?></p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <h3>Total Customers</h3>
            <p><?= $totalCustomers ?></p>
        </div>

        <div class="stat-card revenue-card">
            <div class="stat-icon">💰</div>
            <h3>Total Revenue</h3>
            <p>Rs. <?= number_format((float)$revenue, 2) ?></p>
        </div>

    </div>

    <div class="dashboard-section">
        <div class="section-heading">
            <h2>Recent Bookings</h2>
            <a href="admin_bookings.php" class="btn">View All</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Cost</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($recentBookings->num_rows > 0): ?>

                    <?php while ($b = $recentBookings->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$b['id'] ?></td>
                        <td><?= e($b['customer']) ?></td>
                        <td><?= e($b['vehicle']) ?></td>
                        <td><?= e($b['pickup_date']) ?></td>
                        <td><?= e($b['return_date']) ?></td>
                        <td>Rs. <?= number_format((float)$b['total_cost'], 2) ?></td>
                        <td>
                            <span class="status <?= e($b['status']) ?>">
                                <?= e(ucfirst($b['status'])) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7">No bookings available yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="dashboard-actions">
        <h2>Quick Actions</h2>

        <div class="quick-action-links">
            <a href="admin_vehicles.php" class="btn">🚗 Manage Vehicles</a>
            <a href="admin_bookings.php" class="btn">📋 Manage Bookings</a>
        </div>
    </div>

</div>

<?php page_footer(); ?>
