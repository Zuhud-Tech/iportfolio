<?php
$conn = new mysqli("localhost","root","","biodata");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM siswa WHERE nis='$id'");

header("Location: siswa.php");
?>