<?php
require_once 'config.php';
require_once 'inc/auth.php';
require_once 'models/CarModel.php';
require_once 'inc/header.php';

$carModel = new CarModel($pdo);
$cars = $carModel->getAllAvailable();
?>

<h3>Available Cars</h3>

<div class="row">
  <?php foreach($cars as $car): ?>
    <div class="col-md-6">
      <div class="card mb-3 shadow-sm">
        <div class="card-body">

          <?php if(!empty($car['image'])): ?>
            <img src="uploads/<?php echo $car['image']; ?>" 
                 class="img-fluid rounded mb-2"
                 style="height:200px;object-fit:cover;width:100%;">
          <?php endif; ?>

          <h5><?php echo htmlspecialchars($car['model']); ?></h5>
          <p><strong>Vehicle No:</strong> <?php echo htmlspecialchars($car['vehicle_no']); ?></p>
          <p><strong>Seats:</strong> <?php echo htmlspecialchars($car['seating_capacity']); ?></p>
          <p><strong>Rent/day:</strong> ₹<?php echo htmlspecialchars($car['rent_per_day']); ?></p>

          <?php if(!is_logged_in()): ?>
            <a href="login.php" class="btn btn-primary">
              Rent Car (Login required)
            </a>

          <?php elseif($_SESSION['user']['user_type'] === 'agency'): ?>
            <button class="btn btn-secondary" disabled>
              Agencies cannot book
            </button>

          <?php else: ?>
            <form method="post" action="rent_car.php" class="row g-2">
              <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">

              <div class="col-6">
                <input class="form-control" type="date" name="start_date" required>
              </div>

              <div class="col-4">
                <select name="days" class="form-select" required>
                  <?php for($i=1;$i<=30;$i++): ?>
                    <option value="<?=$i?>">
                      <?=$i?> day<?=$i>1?'s':''?>
                    </option>
                  <?php endfor; ?>
                </select>
              </div>

              <div class="col-2">
                <button class="btn btn-success w-100">Rent</button>
              </div>
            </form>
          <?php endif; ?>

        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once 'inc/footer.php'; ?>
