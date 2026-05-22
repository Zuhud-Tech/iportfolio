<?php
$conn = new mysqli("localhost","root","","biodata");

if(isset($_POST['simpan'])){

    $nis = $_POST['nis'];
    $namasiswa = $_POST['namasiswa'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $tanggallahir = $_POST['tanggallahir'];

    mysqli_query($conn,"INSERT INTO siswa(
        nis,
        namasiswa,
        jk,
        alamat,
        tanggallahir
    ) VALUES (
        '$nis',
        '$namasiswa',
        '$jk',
        '$alamat',
        '$tanggallahir'
    )");

    header("Location: siswa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>

    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Tambah Siswa</h3>

<form method="POST">

    <div class="mb-3">
        <label>NIS</label>

        <input type="text"
               name="nis"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Nama Siswa</label>

        <input type="text"
               name="namasiswa"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>Jenis Kelamin</label>

        <select name="jk" class="form-control">
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Alamat</label>

        <textarea name="alamat"
                  class="form-control"
                  required></textarea>
    </div>

    <div class="mb-3">
        <label>Tanggal Lahir</label>

        <input type="date"
               name="tanggallahir"
               class="form-control"
               required>
    </div>

    <button type="submit"
            name="simpan"
            class="btn btn-primary">
        Simpan
    </button>

</form>

</body>
</html>