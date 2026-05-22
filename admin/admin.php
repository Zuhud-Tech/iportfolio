<?php
session_start();
$conn = new mysqli("localhost", "root", "", "biodata");

// CEK LOGIN
if(!isset($_SESSION['username'])){
    header("Location: http://localhost/iPortfolio/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Halaman Admin</title>

  <!-- Vendor CSS -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

  <!-- Main CSS -->
  <link href="../assets/css/main.css" rel="stylesheet">

<style>

body{
    background: #f4f7fb;
}

/* CONTENT */
.main-content{
    margin-left: 320px;
    padding: 40px;
}

/* TITLE */
.page-title{
    font-size: 38px;
    font-weight: 700;
    color: #1f2937;
}

.welcome-text{
    color: #6b7280;
    margin-bottom: 30px;
}

/* CARD */
.card-custom{
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 35px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

/* CARD HEADER */
.card-header-custom{
    padding: 25px;
    background: white;
    border-bottom: 1px solid #e5e7eb;
}

.card-header-custom h4{
    font-size: 30px;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}

.title-line{
    width: 60px;
    height: 4px;
    background: #149ddd;
    border-radius: 10px;
    margin-top: 12px;
}

/* CARD BODY */
.card-body-custom{
    padding: 25px;
}

/* TABLE */
.table-modern{
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
    background: white;
}

/* TABLE HEADER */
.table-modern thead{
    background: #000;
}

.table-modern thead th{
    color: white;
    padding: 16px;
    font-size: 15px;
    font-weight: 600;
    text-align: left;
}

/* TABLE BODY */
.table-modern tbody td{
    padding: 14px 16px;
    border-bottom: 1px solid #e5e7eb;
    color: #374151;
}

/* ZEBRA */
.table-modern tbody tr:nth-child(even){
    background: #f9fafb;
}

/* HOVER */
.table-modern tbody tr:hover{
    background: #eef7ff;
    transition: 0.3s;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<header id="header" class="header dark-background d-flex flex-column">

    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
      <img src="../assets/img/logo2.jpg" alt="" class="img-fluid rounded-circle">
    </div>

   <a href="../index.php" class="logo d-flex align-items-center justify-content-center">
      <h1 class="sitename">SMKN 4 Bogor</h1>
    </a>

    <!-- NAVBAR -->
    <nav id="navmenu" class="navmenu">

      <ul>

        <li>
          <a href="admin.php" class="active">
            <i class="bi bi-house navicon"></i> Home
          </a>
        </li>

        <!-- ADMIN -->
        <?php if($_SESSION['level'] == 'admin'){ ?>

        <li>
          <a href="akun.php">
            <i class="bi bi-person navicon"></i> Data Akun
          </a>
        </li>

        <?php } ?>

        <!-- OPERATOR 2 -->
        <?php if($_SESSION['level'] == 'operator2'){ ?>

        <li>
          <a href="kelas.php">
            <i class="bi bi-file-earmark-text navicon"></i> Data Kelas
          </a>
        </li>

        <?php } ?>

        <!-- OPERATOR 1 -->
        <?php if($_SESSION['level'] == 'operator1'){ ?>

        <li>
          <a href="siswa.php">
            <i class="bi bi-images navicon"></i> Data Siswa
          </a>
        </li>

        <?php } ?>

      </ul>

    </nav>

</header>

<!-- CONTENT -->
<div class="main-content">

    <h2>Halaman Admin</h2>
<p>Halo, <?php echo $_SESSION['username']; ?> | <a href="../index.php">Logout</a></p>


    <!-- DASHBOARD -->
    <div class="card-custom">

        <div class="card-header-custom">
            <h4>Dashboard</h4>
            <div class="title-line"></div>
        </div>

        <div class="card-body-custom">

            <table class="table-modern">

                <thead>
                    <tr>
                        <th>Informasi</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Username</td>
                        <td><?= $_SESSION['username']; ?></td>
                    </tr>

                    <tr>
                        <td>Level</td>
                        <td><?= $_SESSION['level']; ?></td>
                    </tr>

                    <tr>
                        <td>Status</td>
                        <td>Aktif</td>
                    </tr>

                    <tr>
                        <td>Akses</td>
                        <td>
                            <?php
                            if($_SESSION['level'] == 'admin'){
                                echo "Data Akun";
                            } elseif($_SESSION['level'] == 'operator1'){
                                echo "Data Siswa";
                            } elseif($_SESSION['level'] == 'operator2'){
                                echo "Data Kelas";
                            }
                            ?>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

    </div>

</div>

</body>
</html>