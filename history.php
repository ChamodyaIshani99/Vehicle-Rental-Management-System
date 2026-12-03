
<?php
require 'config.php';
require_login();

$uid = $_SESSION['user']['id'];

// Cancel pending booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    query(
        "UPDATE bookings
         SET status = 'cancelled'
         WHERE id = ? AND user_id = ? AND status = 'pending'",
        [(int)($_POST['id'] ?? 0), $uid]
    );

    flash('Booking cancellation request processed.');
    redirect('history.php');
}

// Get customer bookings
$result = query(
    "SELECT b.*, v.name AS vehicle_name
     FROM bookings b
     JOIN vehicles v ON v.id = b.vehicle_id
     WHERE b.user_id = ?
     ORDER BY b.id DESC",
    [$uid]
);

$bookings = $result->fetch_all(MYSQLI_ASSOC);

// Calculate summary statistics
$totalBookings = count($bookings);
$pending = 0;
$approved = 0;
$rejected = 0;
$cancelled = 0;
$totalSpent = 0;

foreach ($bookings as $booking) {
    switch ($booking['status']) {
        case 'pending':
            $pending++;
            break;
        case 'approved':
            $approved++;
            $totalSpent += (float)$booking['total_cost'];
            break;
        case 'rejected':
            $rejected++;
            break;
        case 'cancelled':
            $cancelled++;
            break;
    }
}

page_header('My Bookings');
?>

<section class="bookings-page">

    <!-- Page heading -->
    <div class="bookings-heading">
        <div>
            <span class="section-eyebrow">YOUR JOURNEY</span>
            <h1>My Bookings</h1>
            <p>Manage your reservations and track your vehicle rental history.</p>
        </div>

        <a href="index.php" class="booking-explore-btn">
            + Book a Vehicle
        </a>
    </div>

    <!-- Summary cards -->
    <div class="booking-stats">

        <div class="booking-stat-card">
            <div class="stat-icon blue">📋</div>
            <div>
                <p>Total Bookings</p>
                <h2><?= $totalBookings ?></h2>
            </div>
        </div>

        <div class="booking-stat-card">
            <div class="stat-icon orange">⏳</div>
            <div>
                <p>Pending</p>
                <h2><?= $pending ?></h2>
            </div>
        </div>

        <div class="booking-stat-card">
            <div class="stat-icon green">✓</div>
            <div>
                <p>Approved</p>
                <h2><?= $approved ?></h2>
            </div>
        </div>

        <div class="booking-stat-card">
            <div class="stat-icon red">✕</div>
            <div>
                <p>Rejected</p>
                <h2><?= $rejected ?></h2>
            </div>
        </div>

    </div>

    <!-- Booking history -->
    <div class="booking-history-card">

        <div class="booking-history-heading">
            <div>
                <h2>Booking History</h2>
                <p>View and manage all your vehicle reservations.</p>
            </div>

            <span class="booking-count">
                <?= $totalBookings ?> Bookings
            </span>
        </div>

        <?php if ($totalBookings > 0): ?>

        <div class="booking-table-wrap">
            <table class="booking-table">

                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Vehicle</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Total Cost</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($bookings as $b): ?>

                    <tr>
                        <td>
                            <span class="booking-id">
                                #<?= (int)$b['id'] ?>
                            </span>
                        </td>

                        <td>
                            <div class="booking-vehicle">
                                <span class="vehicle-icon">🚘</span>
                                <strong><?= e($b['vehicle_name']) ?></strong>
                            </div>
                        </td>

                        <td><?= e($b['pickup_date']) ?></td>

                        <td><?= e($b['return_date']) ?></td>

                        <td class="booking-price">
                            Rs. <?= number_format((float)$b['total_cost'], 2) ?>
                        </td>

                        <td>
                            <span class="booking-status <?= e($b['status']) ?>">
                                <?= e(ucfirst($b['status'])) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($b['status'] === 'pending'): ?>

                                <form method="post"
                                      data-confirm="Are you sure you want to cancel this booking?">

                                    <?= csrf_field() ?>

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$b['id'] ?>">

                                    <button type="submit" class="booking-cancel-btn">
                                        Cancel
                                    </button>
                                </form>

                            <?php else: ?>

                                <span class="no-action">—</span>

                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <?php else: ?>

            <!-- Empty state -->
            <div class="booking-empty">

                <div class="empty-icon">🚗</div>

                <h3>No bookings yet!</h3>

                <p>
                    You haven't booked any vehicles.
                    Explore our vehicles and start your journey today.
                </p>

                <a href="index.php" class="booking-explore-btn">
                    Explore Vehicles →
                </a>

            </div>

        <?php endif; ?>

    </div>

    <!-- Booking information -->
    <div class="booking-note">
        <span>ℹ️</span>
        <div>
            <strong>Booking information</strong>
            <p>
                Pending bookings can be cancelled.
                Approved bookings are confirmed by the administrator.
                Contact the rental administrator for assistance with confirmed bookings.
            </p>
        </div>
    </div>

</section>

<?php page_footer(); ?>
