<?php
require 'config.php';
require_login();
$title = 'Dashboard';
require 'header.php';

// stats
$res = $mysqli->query("SELECT COUNT(*) as jml FROM obat"); $j1 = $res->fetch_assoc()['jml'];
$res = $mysqli->query("SELECT COUNT(*) as jml FROM users"); $j2 = $res->fetch_assoc()['jml'];
$res = $mysqli->query("SELECT COUNT(*) as jml FROM penjualan"); $j3 = $res->fetch_assoc()['jml'];
?>
<div class="mb-4">
  <div style="text-align: center;margin-bottom: 20px;"> 
  <img src="assets/img/jofi.jpeg" alt="banner" class="img-fluid bg-banner shadow-sm border-radius:400px;">
</div>
<div class="mt-4 text-center">
  <h4>Bemvindo, <?php echo htmlspecialchars($_SESSION['user']['nama']); ?>!</h4>
  <p class="text-muted">Gestu Aimoruk, transaksaun, no user husi menu iha leten.</p>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card text-white bg-primary p-3">
      <h6><i class="fa-solid fa-pills"></i> Total Aimoruk</h6>
      <h3><?php echo $j1; ?></h3>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-success p-3">
      <h6><i class="fa-solid fa-users"></i> Total User</h6>
      <h3><?php echo $j2; ?></h3>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-warning p-3">
      <h6><i class="fa-solid fa-money-bill-wave"></i> Total Transaksaun</h6>
      <h3><?php echo $j3; ?></h3>
    </div>
  </div>
</div>



<?php require 'footer.php'; ?>
