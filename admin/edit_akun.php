<?php
$conn = new mysqli("localhost","root","","biodata");

if($conn->connect_error){
    die("Koneksi gagal");
}

/* AMBIL ID */
$id = $_GET['id'];

/* AMBIL DATA */
$data = mysqli_query($conn,"SELECT * FROM akun WHERE idakun='$id'");

$d = mysqli_fetch_assoc($data);

/* UPDATE */
if(isset($_POST['update'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];

    mysqli_query($conn,"UPDATE akun SET
        username='$username',
        password='$password',
        level='$level'
        WHERE idakun='$id'
    ");

    header("Location: akun.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Akun</title>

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

    <h2 class="title">Edit Akun</h2>
    <div class="title-line"></div>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Username</label>

            <input type="text" 
                   name="username" 
                   value="<?= $d['username']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="text" 
                   name="password"
                   value="<?= $d['password']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Level</label>

            <select name="level" class="form-select">

                <option value="admin"
                <?= ($d['level']=='admin') ? 'selected' : ''; ?>>
                admin
                </option>

                <option value="operator1"
                <?= ($d['level']=='operator1') ? 'selected' : ''; ?>>
                operator1
                </option>

                <option value="operator2"
                <?= ($d['level']=='operator2') ? 'selected' : ''; ?>>
                operator2
                </option>

            </select>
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