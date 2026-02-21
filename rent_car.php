<?php
require_once 'config.php';
require_once 'models/CarModel.php';
require_once 'models/BookingModel.php';
require_once 'inc/auth.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['user']['user_type'] !== 'customer') {
    header('Location: index.php');
    exit;
}

$carModel = new CarModel($pdo);
$bookingModel = new BookingModel($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $car_id = (int)$_POST['car_id'];
    $start_date = $_POST['start_date'];
    $days = (int)$_POST['days'];

    $car = $carModel->getById($car_id);

    if (!$car || !$car['is_available']) {
        $_SESSION['flash'] = [
            'type' => 'danger',
            'msg'  => 'Car not available'
        ];
        header('Location: index.php');
        exit;
    }

    // calculate total
    $total = $car['rent_per_day'] * $days;

    // create booking
    $bookingModel->create(
        $car_id,
        $_SESSION['user']['id'],
        $start_date,
        $days,
        $total
    );

    // mark car unavailable
    $stmt = $pdo->prepare("UPDATE cars SET is_available = 0 WHERE id = ?");
    $stmt->execute([$car_id]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'msg'  => 'Car booked successfully'
    ];

    header('Location: my_bookings.php');
    exit;
}

header('Location: index.php');
exit;
