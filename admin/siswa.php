<?php
session_start();
$conn = new mysqli("localhost", "root", "", "biodata");

// CEK LOGIN (hanya admin)
if(!isset($_SESSION['username'])){
    header("Location: http://localhost/iPortfolio/admin.php");
    exit;
}

if($_SESSION['level'] != 'operator1'){
    die("Akses ditolak");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Halaman Admin</title>
 <!-- Vendor CSS -->
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/vendor/aos/aos.css" rel="stylesheet">
<link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
<link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

<!-- Main CSS -->
<link href="../assets/css/main.css" rel="stylesheet">
<style>
/* ================= TABLE MODERN ================= */

.table-modern{
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

/* Header */
.table-modern thead{
    background: linear-gradient(90deg, #1f2937, #111827);
}

.table-modern thead th{
    color: white;
    padding: 16px;
    font-size: 15px;
    font-weight: 600;
    border: none;
    text-align: left;
}

/* Isi */
.table-modern tbody td{
    padding: 14px 16px;
    border-bottom: 1px solid #e5e7eb;
    color: #374151;
    font-size: 14px;
}

/* Zebra */
.table-modern tbody tr:nth-child(even){
    background: #f9fafb;
}

/* Hover */
.table-modern tbody tr:hover{
    background: #eef7ff;
    transition: 0.3s;
}

/* Card */
.card{
    border: none;
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

/* Header Card */
.card-header{
    background: white;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.card-header h4{
    margin: 0;
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
}

/* Garis bawah judul */
.title-line{
    width: 60px;
    height: 4px;
    background: #149ddd;
    border-radius: 10px;
    margin-top: 10px;
}

/* Body */
.card-body{
    padding: 25px;
    background: #fff;
}
</style>
</head>
<body class="container mt-4">

<header id="header" class="header dark-background d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    

    <div class="profile-img">
      <img src="../assets/img/logo2.jpg" alt="" class="img-fluid rounded-circle">
    </div>

   <a href="../index.php" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="assets/img/logo.png" alt=""> -->
      <h1 class="sitename">SMKN 4 Bogor</h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="admin.php" class="active"><i class="bi bi-house navicon"></i>Home</a></li>
        
        <li><a href="siswa.php"><i class="bi bi-images navicon"></i> Data Siswa</a></li>
          </ul>
      </ul>
    </nav>

  </header>
  
  <h2>Halaman Admin</h2>
<p>Halo, <?php echo $_SESSION['username']; ?> | <a href="../index.php">Logout</a></p>

<hr>


<!-- ================= DATA SISWA ================= -->

<div class="card">

    <div class="card-header">
        <h4>Data Siswa</h4>
        <div class="title-line"></div>
    </div>

    <div class="card-body">

        <!-- BUTTON TAMBAH -->
        <a href="tambah_siswa.php" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Tambah Siswa
        </a>

        <table class="table-modern">

            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>JK</th>
                    <th>Alamat</th>
                    <th>Tanggal Lahir</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $data = mysqli_query($conn, "SELECT * FROM siswa");

                while($d = mysqli_fetch_assoc($data)){
                ?>

                <tr>
                    <td><?= $d['nis']; ?></td>
                    <td><?= $d['namasiswa']; ?></td>
                    <td><?= $d['jk']; ?></td>
                    <td><?= $d['alamat']; ?></td>
                    <td><?= $d['tanggallahir']; ?></td>

                    <td>

                        <!-- EDIT -->
                        <a href="edit_siswa.php?id=<?= $d['nis']; ?>" 
                           class="btn btn-warning btn-sm">
                           <i class="bi bi-pencil-square"></i>
                        </a>

                        <!-- DELETE -->
                        <a href="hapus_siswa.php?id=<?= $d['nis']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                           <i class="bi bi-trash"></i>
                        </a>

                    </td>
                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>
</div>