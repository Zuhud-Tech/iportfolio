<?php
$conn = new mysqli("localhost","root","","biodata");

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM siswa WHERE nis='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $namasiswa = $_POST['namasiswa'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $tanggallahir = $_POST['tanggallahir'];

    mysqli_query($conn,"UPDATE siswa SET
        namasiswa='$namasiswa',
        jk='$jk',
        alamat='$alamat',
        tanggallahir='$tanggallahir'
        WHERE nis='$id'
    ");

    header("Location: siswa.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>

    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .card-form{
            max-width: 600px;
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

        .form-control,
        .form-select{
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #d1d5db;
        }

        .form-control:focus,
        .form-select:focus{
            border-color: #149ddd;
            box-shadow: 0 0 0 0.15rem rgba(20,157,221,0.2);
        }

        textarea.form-control{
            min-height: 120px;
            resize: none;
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

    <h2 class="title">Edit Siswa</h2>
    <div class="title-line"></div>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Siswa</label>

            <input type="text"
                   name="namasiswa"
                   value="<?= $d['namasiswa']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>

            <select name="jk" class="form-select">

                <option value="Laki-laki"
                <?= ($d['jk']=='Laki-laki') ? 'selected' : ''; ?>>
                Laki-laki
                </option>

                <option value="Perempuan"
                <?= ($d['jk']=='Perempuan') ? 'selected' : ''; ?>>
                Perempuan
                </option>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>

            <textarea name="alamat"
                      class="form-control"
                      required><?= $d['alamat']; ?></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Tanggal Lahir</label>

            <input type="date"
                   name="tanggallahir"
                   value="<?= $d['tanggallahir']; ?>"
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