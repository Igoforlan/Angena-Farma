<?php
require 'config.php';
if(is_logged_in()) header('Location: index.php');
$error=''; $success='';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    // cek username
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param('s',$username); $stmt->execute(); $r = $stmt->get_result();
    if($r->fetch_assoc()){
        $error = "Username sudah digunakan";
    } else {
        $pass = md5($password);
        $stmt = $mysqli->prepare("INSERT INTO users (username,password,nama,role) VALUES(?,?,?, 'kasir')");
        $stmt->bind_param('sss',$username,$pass,$nama);
        if($stmt->execute()){
            $success = "Registrasi berhasil. Silakan login.";
        } else $error = "Gagal registrasi.";
    }
}
$title='Daftar';
require 'header.php';
?>
<div class="card card-login">
  <h4 class="mb-3 text-center">Rejistu Akun</h4>
  <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
  <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label>Naran</label><input name="nama" class="form-control" required></div>
    <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
    <div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
    <button class="btn btn-primary w-100">Rejistu</button>
    <p class="mt-3 text-center small">Rejistu tiha ona? <a href="login.php">Login</a></p>
  </form>
</div>
<?php require 'footer.php'; ?>
