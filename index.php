<?php
require 'config.php';
$q     = trim($_GET['q'] ?? '');
$type  = $_GET['type'] ?? '';
$max   = $_GET['max'] ?? '';
$seats = $_GET['seats'] ?? '';
$from  = $_GET['from'] ?? '';
$to    = $_GET['to'] ?? '';

$sql = "SELECT * FROM vehicles WHERE status='available'";
$p = [];
if ($q !== '')          { $sql .= " AND name LIKE ?";      $p[] = "%$q%"; }
if ($type !== '')       { $sql .= " AND type=?";           $p[] = $type; }
if (is_numeric($max))   { $sql .= " AND price_per_day<=?"; $p[] = $max; }
if (is_numeric($seats)) { $sql .= " AND seats>=?";         $p[] = $seats; }
if (valid_date($from) && valid_date($to) && $to >= $from) {
    $sql .= " AND id NOT IN (SELECT vehicle_id FROM bookings
              WHERE status='approved' AND pickup_date<=? AND return_date>=?)";
    array_push($p, $to, $from);
}
$vehicles = query($sql . " ORDER BY name", $p);
page_header('Find Your Ride'); ?>
<section class="hero">
  <div class="hero-content">
    <div class="eyebrow">✦ Your journey starts here</div>
    <h1>Find the right ride. <span>Enjoy the journey.</span></h1>
    <p>From everyday drives to weekend getaways, discover a vehicle that fits your plans and your budget.</p>
    <a class="hero-cta" href="#available-vehicles">Explore vehicles <span>→</span></a>
  </div>
</section>

<section class="search-panel" aria-label="Search vehicles">
  <form method="get" action="index.php">
    <div class="field">
      <label for="search-q">What are you looking for?</label>
      <input id="search-q" name="q" placeholder="Search vehicle name" value="<?= e($q) ?>">
    </div>
    <div class="field">
      <label for="search-type">Vehicle type</label>
      <select id="search-type" name="type">
        <option value="">All types</option>
        <?php foreach (TYPES as $t): ?>
          <option value="<?= e($t) ?>" <?= $type === $t ? 'selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="search-from">Pickup date</label>
      <input id="search-from" type="date" name="from" min="<?= date('Y-m-d') ?>" value="<?= e($from) ?>">
    </div>
    <div class="field">
      <label for="search-to">Return date</label>
      <input id="search-to" type="date" name="to" min="<?= date('Y-m-d') ?>" value="<?= e($to) ?>">
    </div>
    <button type="submit">Search rides <span>→</span></button>
  </form>
</section>

<section id="available-vehicles">
  <div class="section-head">
    <div>
      <div class="section-kicker">Ready when you are</div>
      <h2>Explore our vehicles</h2>
      <p>Choose a ride that makes every trip better.</p>
    </div>
    <span class="nav-user"><?= $vehicles->num_rows ?> vehicle(s) available</span>
  </div>

  <form class="filters" method="get" action="index.php">
    <input type="hidden" name="q" value="<?= e($q) ?>">
    <input type="hidden" name="type" value="<?= e($type) ?>">
    <input type="hidden" name="from" value="<?= e($from) ?>">
    <input type="hidden" name="to" value="<?= e($to) ?>">
    <label>Maximum price / day
      <input type="number" name="max" min="0" placeholder="Any price" value="<?= e($max) ?>">
    </label>
    <label>Minimum seats
      <input type="number" name="seats" min="1" placeholder="Any seats" value="<?= e($seats) ?>">
    </label>
    <div><button type="submit">Apply filters</button></div>
    <div><a href="index.php">Clear filters</a></div>
  </form>

  <?php if ($vehicles->num_rows): ?>
  <div class="grid">
    <?php while ($v = $vehicles->fetch_assoc()): ?>
      <article class="card">
        <div class="card-media">
          <?php if ($v['image']): ?>
            <img src="uploads/<?= e($v['image']) ?>" alt="<?= e($v['name']) ?>">
          <?php else: ?>
            <div class="noimg" aria-label="Vehicle image unavailable">🚘</div>
          <?php endif; ?>
        </div>
        <div class="card-body">
          <h3><?= e($v['name']) ?></h3>
          <div class="vehicle-meta">
            <span><?= e($v['type']) ?></span>
            <span><?= (int)$v['seats'] ?> seats</span>
            <span><?= e($v['fuel']) ?></span>
            <span><?= e($v['transmission']) ?></span>
          </div>
          <div class="card-bottom">
            <div class="price">Rs. <?= number_format($v['price_per_day'], 2) ?> <small>/ day</small></div>
            <a class="btn" href="book.php?id=<?= (int)$v['id'] ?>">Book now →</a>
          </div>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
  <?php else: ?>
    <div class="empty-state"><strong>No vehicles found</strong>Try changing your search or clearing the filters.</div>
  <?php endif; ?>
</section>
<?php page_footer(); ?>
