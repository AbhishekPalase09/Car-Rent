<?php
require_once 'config.php';
require_once 'inc/auth.php';
require_once 'models/BookingModel.php';

require_role('customer');

require_once 'inc/header.php';

$bModel = new BookingModel($pdo);
$bookings = $bModel->getByCustomer($_SESSION['user']['id']);
?>

<h3>My Bookings</h3>

<table class="table table-striped">
  <thead>
    <tr>
      <th>Car</th>
      <th>Vehicle No</th>
      <th>Start</th>
      <th>Days</th>
      <th>Total</th>
      <th>Booked On</th>
    </tr>
  </thead>

  <tbody>
  <?php if (empty($bookings)): ?>
    <tr>
      <td colspan="6" class="text-center text-muted">
        No bookings yet.
      </td>
    </tr>
  <?php endif; ?>

  <?php foreach($bookings as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b['model']) ?></td>
      <td><?= htmlspecialchars($b['vehicle_no']) ?></td>
      <td><?= $b['start_date'] ?></td>
      <td><?= $b['days'] ?></td>
      <td>₹<?= $b['total_amount'] ?></td>
      <td><?= $b['created_at'] ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once 'inc/footer.php'; ?>
