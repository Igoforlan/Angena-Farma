<?php
require 'config.php';
if(is_logged_in()) header('Location: index.php');
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare("SELECT id,username,password,nama,role FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if($user = $res->fetch_assoc()){
        if($user['password'] === md5($password)){
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: index.php'); exit;
        }
    }
    $error = 'Username atau password salah';
}
$title = 'Login';
require 'header.php';
?>
<div class="card card-login">
  <h4 class="mb-3 text-center">Asesu Apotek</h4>
  <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
    <button class="btn btn-primary w-100">Login</button>
    <p class="mt-3 text-center small">Seidauk Rejistu? <a href="register.php">Rejistu</a></p>
  </form>
</div>
<?php require 'footer.php'; ?>
