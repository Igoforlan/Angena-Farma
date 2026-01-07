<?php
require 'config.php';
require_login();
$title = 'Kelola Obat';
require 'header.php';

$upload_dir = __DIR__ . '/assets/img/';

// Tambah obat
if(isset($_POST['tambah'])){
    $kode = $_POST['kode']; $nama = $_POST['nama']; $satuan = $_POST['satuan'];
    $harga_beli = $_POST['harga_beli']; $harga_jual = $_POST['harga_jual']; $stok = $_POST['stok'];
    $ket = $_POST['keterangan'];
    $foto = 'default.png';
    if(!empty($_FILES['foto']['name'])){
        $fn = time() . '_' . basename($_FILES['foto']['name']);
        $target = $upload_dir . $fn;
        if(move_uploaded_file($_FILES['foto']['tmp_name'], $target)) $foto = $fn;
    }
    $stmt = $mysqli->prepare("INSERT INTO obat (kode,nama,satuan,harga_beli,harga_jual,stok,foto,keterangan) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param('sssidiss',$kode,$nama,$satuan,$harga_beli,$harga_jual,$stok,$foto,$ket);
    $stmt->execute();
    header('Location: obat.php'); exit;
}

// Edit obat
if(isset($_POST['edit'])){
    $id = $_POST['id']; $kode = $_POST['kode']; $nama = $_POST['nama']; $satuan = $_POST['satuan'];
    $harga_beli = $_POST['harga_beli']; $harga_jual = $_POST['harga_jual']; $stok = $_POST['stok']; $ket = $_POST['keterangan'];
    // ambil current foto
    $r = $mysqli->query("SELECT foto FROM obat WHERE id=" . (int)$id)->fetch_assoc();
    $foto = $r['foto'] ?: 'default.png';
    if(!empty($_FILES['foto']['name'])){
        $fn = time() . '_' . basename($_FILES['foto']['name']);
        $target = $upload_dir . $fn;
        if(move_uploaded_file($_FILES['foto']['tmp_name'], $target)){
            // hapus file lama bila bukan default
            if($foto !== 'default.png' && file_exists($upload_dir . $foto)) unlink($upload_dir . $foto);
            $foto = $fn;
        }
    }
    $stmt = $mysqli->prepare("UPDATE obat SET kode=?, nama=?, satuan=?, harga_beli=?, harga_jual=?, stok=?, foto=?, keterangan=? WHERE id=?");
    $stmt->bind_param('sssidissi',$kode,$nama,$satuan,$harga_beli,$harga_jual,$stok,$foto,$ket,$id);
    $stmt->execute();
    header('Location: obat.php'); exit;
}

// Hapus obat
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    $r = $mysqli->query("SELECT foto FROM obat WHERE id={$id}")->fetch_assoc();
    if($r && $r['foto'] && $r['foto'] !== 'default.png'){
        $file = $upload_dir . $r['foto'];
        if(file_exists($file)) unlink($file);
    }
    $mysqli->query("DELETE FROM obat WHERE id={$id}");
    header('Location: obat.php'); exit;
}

// Ambil data obat
$res = $mysqli->query("SELECT * FROM obat ORDER BY nama ASC");
$obats = $res->fetch_all(MYSQLI_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Gestu Aimoruk</h3>
  <?php if(is_admin()): ?>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">Aumenta Aimoruk</button>
  <?php endif; ?>
</div>

<table class="table table-hover bg-white shadow-sm rounded">
  <thead class="table-light"><tr><th>Imajen</th><th>Kode</th><th>Naran</th><th>Folin</th><th>Stok</th><th>Aksaun</th></tr></thead>
  <tbody>
  <?php foreach($obats as $o): ?>
    <tr>
      <td><img src="assets/img/<?php echo htmlspecialchars($o['foto']); ?>" class="img-obat zoomable" onclick2="showImage(this.src)"></td>
      <td><?php echo htmlspecialchars($o['kode']); ?></td>
      <td><?php echo htmlspecialchars($o['nama']); ?><br><small class="text-muted"><?php echo htmlspecialchars($o['keterangan']); ?></small></td>
      <td><?php echo number_format($o['harga_jual'],0,',','.'); ?></td>
      <td><?php echo (int)$o['stok']; ?></td>
      <td>
        <?php if(is_admin()): ?>
          <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $o['id']; ?>"><i class="bi bi-pencil"></i> Edit</button>
          <a href="obat.php?hapus=<?php echo $o['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hamos Aimoruk ida nee?')"><i class="bi bi-trash"></i></a>
        <?php else: ?>
          <span class="badge bg-secondary">Hare'e Deit</span>
        <?php endif; ?>
      </td>
    </tr>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEdit<?php echo $o['id']; ?>" tabindex="-1">
      <div class="modal-dialog">
        <form method="post" enctype="multipart/form-data" class="modal-content">
          <div class="modal-header"><h5 class="modal-title">Edit Aimoruk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="id" value="<?php echo $o['id']; ?>">
            <input name="kode" class="form-control mb-2" value="<?php echo htmlspecialchars($o['kode']); ?>" required>
            <input name="nama" class="form-control mb-2" value="<?php echo htmlspecialchars($o['nama']); ?>" required>
            <input name="satuan" class="form-control mb-2" value="<?php echo htmlspecialchars($o['satuan']); ?>">
            <input name="harga_beli" class="form-control mb-2" value="<?php echo htmlspecialchars($o['harga_beli']); ?>">
            <input name="harga_jual" class="form-control mb-2" value="<?php echo htmlspecialchars($o['harga_jual']); ?>">
            <input name="stok" class="form-control mb-2" value="<?php echo htmlspecialchars($o['stok']); ?>">
            <label>Imajen (opsional)</label>
            <input type="file" name="foto" class="form-control mb-2">
            <textarea name="keterangan" class="form-control"><?php echo htmlspecialchars($o['keterangan']); ?></textarea>
          </div>
          <div class="modal-footer"><button name="edit" class="btn btn-primary">Save</button></div>
        </form>
      </div>
    </div>

  <?php endforeach; ?>
  </tbody>
</table>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Aumenta Aimoruk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input name="kode" class="form-control mb-2" placeholder="Kode" required>
        <input name="nama" class="form-control mb-2" placeholder="Naran" required>
        <input name="satuan" class="form-control mb-2" placeholder="Satuan">
        <input name="harga_beli" type="number" class="form-control mb-2" placeholder="Folin Hola">
        <input name="harga_jual" type="number" class="form-control mb-2" placeholder="Folin Fa'an">
        <input name="stok" type="number" class="form-control mb-2" placeholder="Stok">
        <label>Imajen</label>
        <input type="file" name="foto" class="form-control mb-2">
        <textarea name="keterangan" class="form-control" placeholder="Deskrisaun"></textarea>
      </div>
      <div class="modal-footer"><button name="tambah" class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<?php require 'footer.php'; ?>
