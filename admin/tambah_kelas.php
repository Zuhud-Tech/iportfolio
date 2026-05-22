<?php
$conn = new mysqli("localhost","root","","biodata");

if(isset($_POST['simpan'])){

    $namakelas = $_POST['namakelas'];
    $nis = $_POST['nis'];

    if(mysqli_query($conn,"INSERT INTO kelas(
        namakelas,
        nis
    ) VALUES (
        '$namakelas',
        '$nis'
    )")){
    
    echo "Berhasil";

} else {

    echo mysqli_error($conn);

}

    header("Location: kelas.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>

    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Tambah Kelas</h3>

<form method="POST">

    <div class="mb-3">
        <label>Nama Kelas</label>

        <input type="text"
               name="namakelas"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label>NIS</label>

        <input type="text"
               name="nis"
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