<?php
require 'config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT p.*, u.nama as kasir FROM penjualan p LEFT JOIN users u ON p.kasir_id=u.id WHERE p.id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if(!$p) { echo "Invoice tidak ditemukan"; exit; }
$details = $mysqli->query("SELECT d.*, o.nama FROM penjualan_detail d LEFT JOIN obat o ON d.obat_id=o.id WHERE d.penjualan_id={$id}")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Invoice <?php echo $p['nomor']; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container my-4">
  <div class="card p-3">
    <h3>Invoice: <?php echo htmlspecialchars($p['nomor']); ?></h3>
    <p>Tanggal: <?php echo $p['tanggal']; ?> | Kasir: <?php echo htmlspecialchars($p['kasir']); ?></p>
    <table class="table">
      <thead><tr><th>Nama</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
      <tbody>
      <?php foreach($details as $d): ?>
        <tr>
          <td><?php echo htmlspecialchars($d['nama']); ?></td>
          <td><?php echo $d['qty']; ?></td>
          <td><?php echo number_format($d['harga'],0,',','.'); ?></td>
          <td><?php echo number_format($d['subtotal'],0,',','.'); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="text-end">
      <p>Total: <?php echo number_format($p['total'],0,',','.'); ?></p>
      <p>Diterima: <?php echo number_format($p['diterima'],0,',','.'); ?></p>
      <p>Kembalian: <?php echo number_format($p['kembalian'],0,',','.'); ?></p>
    </div>
    <div class="mt-3">
      <button class="btn btn-primary" onclick="window.print()">Cetak</button>
      <a href="penjualan.php" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
</div>
</body></html>
