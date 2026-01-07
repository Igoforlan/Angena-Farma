<?php
require 'config.php';
require_login();
if(!is_admin()){ echo "<div class='alert alert-danger'> Admin mak bele asesu halaman user.</div>"; exit; }
$title='Kelola User';
require 'header.php';

// tambah user
if(isset($_POST['tambah'])){
    $nama = $_POST['nama']; $username = $_POST['username']; $password = md5($_POST['password']); $role = $_POST['role'];
    $stmt = $mysqli->prepare("INSERT INTO users (username,password,nama,role) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss',$username,$password,$nama,$role); $stmt->execute();
    header('Location: user.php'); exit;
}

// hapus
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    $mysqli->query("DELETE FROM users WHERE id={$id}");
    header('Location: user.php'); exit;
}

$users = $mysqli->query("SELECT * FROM users ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Gestu User</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">Aumenta User</button>
</div>

<table class="table table-striped">
<thead><tr><th>Naran</th><th>Username</th><th>Role</th><th>Aksaun</th></tr></thead>
<tbody>
<?php foreach($users as $u): ?>
<tr>
  <td><?php echo htmlspecialchars($u['nama']); ?></td>
  <td><?php echo htmlspecialchars($u['username']); ?></td>
  <td><?php echo $u['role']; ?></td>
  <td>
    <?php if($u['username'] !== 'admin'): ?>
      <a href="user.php?hapus=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user?')">Hamos</a>
    <?php else: ?>
      <span class="badge bg-secondary">Protected</span>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- modal tambah user -->
<div class="modal fade" id="modalTambah" tabindex="-1"><div class="modal-dialog">
<form method="post" class="modal-content">
  <div class="modal-header"><h5 class="modal-title">Tambah User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <input name="nama" class="form-control mb-2" placeholder="Naran" required>
    <input name="username" class="form-control mb-2" placeholder="Username" required>
    <input name="password" class="form-control mb-2" placeholder="Password" required>
    <select name="role" class="form-select mb-2"><option value="kasir">Kasir</option><option value="admin">Admin</option></select>
  </div>
  <div class="modal-footer"><button name="tambah" class="btn btn-primary">Simpan</button></div>
</form>
</div></div>

<?php require 'footer.php'; ?>
