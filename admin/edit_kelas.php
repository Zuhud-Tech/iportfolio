<?php
$conn = new mysqli("localhost","root","","biodata");

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM kelas WHERE idkelas='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $namakelas = $_POST['namakelas'];
    $nis = $_POST['nis'];

    mysqli_query($conn,"UPDATE kelas SET
        namakelas='$namakelas',
        nis='$nis'
        WHERE idkelas='$id'
    ");

    header("Location: kelas.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kelas</title>

    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .card-form{
            max-width: 550px;
            margin: 60px auto;
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .title{
            font-size: 32px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .title-line{
            width: 60px;
            height: 4px;
            background: #149ddd;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .form-label{
            font-weight: 600;
            color: #374151;
        }

        .form-control{
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #d1d5db;
        }

        .form-control:focus{
            border-color: #149ddd;
            box-shadow: 0 0 0 0.15rem rgba(20,157,221,0.2);
        }

        .btn-update{
            background: #149ddd;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-update:hover{
            background: #0d8ac7;
            color: white;
        }

    </style>

</head>

<body>

<div class="card-form">

    <h2 class="title">Edit Kelas</h2>
    <div class="title-line"></div>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Kelas</label>

            <input type="text"
                   name="namakelas"
                   value="<?= $d['namakelas']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">NIS</label>

            <input type="text"
                   name="nis"
                   value="<?= $d['nis']; ?>"
                   class="form-control"
                   required>
        </div>

        <button type="submit"
                name="update"
                class="btn-update">
            Update Data
        </button>

    </form>

</div>

</body>
</html>