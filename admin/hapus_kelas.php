<?php
$conn = new mysqli("localhost","root","","biodata");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM kelas WHERE idkelas='$id'");

header("Location: kelas.php");
?>