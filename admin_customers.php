
<?php
require 'config.php';
require_admin();

// Search customers
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $customers = query(
        "SELECT u.id, u.name, u.email, u.phone, u.created_at,
                COUNT(b.id) AS total_bookings
         FROM users u
         LEFT JOIN bookings b ON b.user_id = u.id
         WHERE u.role = 'customer'
         AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)
         GROUP BY u.id
         ORDER BY u.id DESC",
        ["%$search%", "%$search%", "%$search%"]
    );
} else {
    $customers = query(
        "SELECT u.id, u.name, u.email, u.phone, u.created_at,
                COUNT(b.id) AS total_bookings
         FROM users u
         LEFT JOIN bookings b ON b.user_id = u.id
         WHERE u.role = 'customer'
         GROUP BY u.id
         ORDER BY u.id DESC"
    );
}

// Selected customer's booking history
$selectedId = (int)($_GET['customer_id'] ?? 0);
$selectedCustomer = null;
$customerBookings = null;

if ($selectedId > 0) {
    $selectedCustomer = query(
        "SELECT id, name, email, phone
         FROM users
         WHERE id = ? AND role = 'customer'",
        [$selectedId]
    )->fetch_assoc();

    if ($selectedCustomer) {
        $customerBookings = query(
            "SELECT b.*, v.name AS vehicle
             FROM bookings b
             JOIN vehicles v ON v.id = b.vehicle_id
             WHERE b.user_id = ?
             ORDER BY b.id DESC",
            [$selectedId]
        );
    }
}

page_header('Manage Customers');
?>

<div class="dashboard-container">

    <div class="dashboard-heading">
        <h1>Customer Management</h1>
        <p>View registered customers and their booking details.</p>
    </div>

    <?php if ($selectedCustomer): ?>

        <div class="dashboard-section">
            <div class="section-heading">
                <h2>Customer Details</h2>
                <a href="admin_customers.php" class="btn">
                    Back to Customers
                </a>
            </div>

            <p><strong>Name:</strong>
                <?= e($selectedCustomer['name']) ?></p>

            <p><strong>Email:</strong>
                <?= e($selectedCustomer['email']) ?></p>

            <p><strong>Phone:</strong>
                <?= e($selectedCustomer['phone']) ?></p>
        </div>

        <div class="dashboard-section">
            <h2>Booking History</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Vehicle</th>
                            <th>Pickup Date</th>
                            <th>Return Date</th>
                            <th>Total Cost</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($customerBookings->num_rows > 0): ?>
                        <?php while ($b = $customerBookings->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int)$b['id'] ?></td>
                                <td><?= e($b['vehicle']) ?></td>
                                <td><?= e($b['pickup_date']) ?></td>
                                <td><?= e($b['return_date']) ?></td>
                                <td>
                                    Rs. <?= number_format((float)$b['total_cost'], 2) ?>
                                </td>
                                <td>
                                    <span class="status <?= e($b['status']) ?>">
                                        <?= e(ucfirst($b['status'])) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No bookings found for this customer.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($selectedId > 0): ?>

        <div class="flash">Customer not found.</div>
        <a href="admin_customers.php" class="btn">Back to Customers</a>

    <?php else: ?>

        <div class="dashboard-section">

            <form method="get" class="customer-search">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by name, email or phone..."
                    value="<?= e($search) ?>"
                >
                <button type="submit">Search</button>
                <a href="admin_customers.php" class="btn btn-secondary">
                    Clear
                </a>
            </form>

            <div class="section-heading">
                <h2>Registered Customers</h2>
                <span><?= $customers->num_rows ?> customer(s)</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Bookings</th>
                            <th>Joined Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($customers->num_rows > 0): ?>
                        <?php while ($c = $customers->fetch_assoc()): ?>
                            <tr>
                                <td><?= (int)$c['id'] ?></td>
                                <td><?= e($c['name']) ?></td>
                                <td><?= e($c['email']) ?></td>
                                <td><?= e($c['phone']) ?></td>
                                <td><?= (int)$c['total_bookings'] ?></td>
                                <td><?= e($c['created_at']) ?></td>
                                <td>
                                    <a
                                        class="btn"
                                        href="admin_customers.php?customer_id=<?= (int)$c['id'] ?>"
                                    >
                                        View Bookings
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">No customers found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php endif; ?>

</div>

<?php page_footer(); ?>
