<?php
require_once 'config.php';
require_once 'inc/auth.php';
require_once 'models/CarModel.php';

require_role('agency');

$carModel = new CarModel($pdo);

if (isset($_GET['id'])) {
    $car_id = (int)$_GET['id'];
    $carModel->deleteCar($car_id, $_SESSION['user']['id']);
}

header('Location: add_car.php');
exit;
