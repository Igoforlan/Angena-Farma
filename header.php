<?php
// header.php (include di setiap halaman)
if(!isset($title)) $title = 'Apotek Klinik';
?>
<!doctype html>
<html lang="id">
<head>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<!-- Custom CSS -->
<style>

css
.img-obat {
  transition: transform 0.2s ease-in-out;
  cursor: pointer;
}
.img-obat:hover {
  transform: scale(2.5); /*Sesuaikan ukuran */
  z-index: 50;
  position: relative;
}

nav {
  font-family: 'Poppins', sans-serif;
  background-color: #007bff;
  padding: 10px 0;
}

nav a {
  color: white;
  text-decoration: none;
  padding: 10px 15px;
  transition: all 0.3s ease;
  display: inline-block;
}

nav a:hover {
    background-color: rgba(255, 255, 255, 0.2); /* transparan */
    color: #fff; /* tetap putih */
    transform: scale(1.1);
    border-radius: 8px;
}



  body {
    font-family: 'Poppins', sans-serif;
    background-color: #f5f5f5;
    color: #333;
  }
  .btn-tambah {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .btn-tambah:hover {
    background-color: #0056b3;
  }
  .table-container {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 20px;
  }
</style>


  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($title); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php"> Klinika Angena Farma</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <?php if(is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="obat.php">Aimoruk</a></li>
          <li class="nav-item"><a class="nav-link" href="penjualan.php">Kompras</a></li>
            <li class="nav-item"><a class="nav-link" href="user.php"> User</a></li>
          
          <li class="nav-item">
  <a class="nav-link" href="tentang.php">Kona Ba Ami</a>
  <?php if(is_admin()): ?>
</li>
<?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Rejistu</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
