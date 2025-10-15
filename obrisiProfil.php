<?php
session_start();
$host= 'localhost';
$serverName= 'root';
$password = '';
$dbname = 'korisnici';
$conn = mysqli_connect($host,$serverName,$password,$dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$mail = $_SESSION['email'];
$sql = "DELETE from podaci WHERE email = '$mail'";
header("Location: login.php");
mysqli_query($conn,$sql);
mysqli_close($conn);
session_unset();
session_destroy();
?>