<?php
session_start();
$conn = new mysqli("localhost", "root", "", "biodata");

if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn,
        "SELECT * FROM akun 
         WHERE username='$user' 
         AND password='$pass'"
    );

    $cek = mysqli_num_rows($data);

    if($cek > 0){

        // ambil data akun
        $akun = mysqli_fetch_assoc($data);

        // simpan session
        $_SESSION['username'] = $akun['username'];
        $_SESSION['level'] = $akun['level'];

        // redirect
        header("Location: admin/admin.php");
        exit;

    } else {

        echo "
        <div class='alert alert-danger'>
            Login gagal!
        </div>
        ";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f4f7fb;
        }

        .login-box{
            width: 400px;
            margin: 100px auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .title{
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
        }

        .btn-login{
            width: 100%;
        }
    </style>

</head>

<body>

<div class="login-box">

    <h3 class="title">Login Admin</h3>

    <form method="POST">

        <div class="mb-3">
            <input 
                type="text" 
                name="username" 
                class="form-control"
                placeholder="Username"
                required
            >
        </div>

        <div class="mb-3">
            <input 
                type="password" 
                name="password" 
                class="form-control"
                placeholder="Password"
                required
            >
        </div>

        <button 
            type="submit" 
            name="login" 
            class="btn btn-primary btn-login"
        >
            Login
        </button>

    </form>

</div>

</body>
</html>