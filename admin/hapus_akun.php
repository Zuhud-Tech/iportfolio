<?php
$conn = new mysqli("localhost","root","","biodata");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM akun WHERE idakun='$id'");

header("Location: admin.php");
?>