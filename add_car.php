<?php
require_once 'config.php';
require_once 'inc/auth.php';
require_once 'models/CarModel.php';

require_role('agency');

$carModel = new CarModel($pdo);
$errors = [];

/* ---------- ADD CAR ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $model = trim($_POST['model']);
    $vehicle_no = trim($_POST['vehicle_no']);
    $seating = (int)$_POST['seating_capacity'];
    $rent = (float)$_POST['rent_per_day'];

    if (!$model || !$vehicle_no || $seating <= 0 || $rent <= 0) {
        $errors[] = "Fill all valid values.";
    }

    /* IMAGE UPLOAD */
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {

        $targetDir = 'uploads/';

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }

    if (empty($errors)) {
        $carModel->addCar(
            $_SESSION['user']['id'],
            $model,
            $vehicle_no,
            $seating,
            $rent,
            $imageName
        );

        header("Location: add_car.php?success=1");
        exit;
    }
}

/* ---------- FETCH AGENCY CARS ---------- */
$cars = $carModel->getByAgency($_SESSION['user']['id']);

require_once 'inc/header.php';
?>

<div class="row">

    <!-- ADD CAR FORM -->
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body">
                <h4>Add New Car</h4>

                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div>
                <?php endforeach; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Car added successfully!</div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Model</label>
                        <input class="form-control" name="model">
                    </div>

                    <div class="mb-3">
                        <label>Vehicle Number</label>
                        <input class="form-control" name="vehicle_no">
                    </div>

                    <div class="mb-3">
                        <label>Seating Capacity</label>
                        <input class="form-control" type="number" name="seating_capacity">
                    </div>

                    <div class="mb-3">
                        <label>Rent per Day (₹)</label>
                        <input class="form-control" type="number" step="0.01" name="rent_per_day">
                    </div>

                    <div class="mb-3">
                        <label>Car Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>

                    <button class="btn btn-primary w-100">Add Car</button>
                </form>
            </div>
        </div>
    </div>

    <!-- CAR LIST -->
    <div class="col-md-7">
        <h4>My Cars</h4>

        <?php if (empty($cars)): ?>
            <p class="text-muted">No cars added yet.</p>
        <?php endif; ?>

        <?php foreach ($cars as $car): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">

                    <?php if (!empty($car['image'])): ?>
                        <img src="uploads/<?php echo $car['image']; ?>"
                             class="img-fluid rounded mb-2"
                             style="height:180px;object-fit:cover;width:100%;">
                    <?php endif; ?>

                    <h5><?php echo htmlspecialchars($car['model']); ?></h5>
                    <p><strong>Vehicle No:</strong> <?php echo htmlspecialchars($car['vehicle_no']); ?></p>
                    <p><strong>Seats:</strong> <?php echo $car['seating_capacity']; ?></p>
                    <p><strong>Rent/day:</strong> ₹<?php echo $car['rent_per_day']; ?></p>

                    <a href="delete_car.php?id=<?php echo $car['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this car?')">
                        Delete
                    </a>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php require_once 'inc/footer.php'; ?>
