<?php
require_once 'config.php';
require_once 'models/UserModel.php';
require_once 'inc/header.php';

$userModel = new UserModel($pdo);
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = $userModel->findByEmail($email);

    if ($user && password_verify($password, $user['password_hash'])) {

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'user_type' => $user['user_type']
        ];

        header('Location: index.php');
        exit;

    } else {
        $err = 'Invalid credentials';
    }
}
?>

<div class="card mx-auto shadow" style="max-width:600px">
  <div class="card-body">
    <h5 class="card-title">Login</h5>

    <?php if($err): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label>Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>

      <button class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>

<?php require_once 'inc/footer.php'; ?>
