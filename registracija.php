<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $mail = $_POST["mail"];
    $pass = md5($_POST["pass"]);
    $club = $_POST["club"];
    $sport = $_POST["sport"]; 
    $tip = "Korisnik";
    $host= 'localhost';
    $serverName= 'root';
    $password = '';
    $dbname = 'korisnici';
    $conn = mysqli_connect($host,$serverName,$password,$dbname);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $proveriKorisnika = "SELECT * FROM podaci WHERE email = '$mail'";
    $result = mysqli_query($conn, $proveriKorisnika);
    if (mysqli_num_rows($result) > 0) {
        header("Location: register.php?error=exists"); 
    } else {
        $sql = "INSERT INTO podaci (ime, prezime, email, ime_kluba, sifra, sport, tip) VALUES ('$fname', '$lname', '$mail', '$club', '$pass', '$sport', '$tip')";
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php");
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}
?>
