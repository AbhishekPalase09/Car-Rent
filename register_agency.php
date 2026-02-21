<?php
require_once 'config.php';
require_once 'models/UserModel.php';
require_once 'inc/header.php';

$userModel = new UserModel($pdo);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$name || !$email || !$password) {
        $errors[] = "All fields required";
    }

    if ($userModel->findByEmail($email)) {
        $errors[] = "Email already registered";
    }

    if (empty($errors)) {
        $pw = password_hash($password, PASSWORD_BCRYPT);
        $userModel->create($name, $email, $pw, 'agency');
        header('Location: login.php');
        exit;
    }
}
?>

<div class="card mx-auto shadow" style="max-width:600px">
  <div class="card-body">
    <h5 class="card-title">Register - Agency</h5>

    <?php foreach($errors as $e): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="post">
      <div class="mb-3">
        <label>Name</label>
        <input class="form-control" name="name" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>

      <button class="btn btn-primary w-100">Register</button>
    </form>
  </div>
</div>

<?php require_once 'inc/footer.php'; ?>
