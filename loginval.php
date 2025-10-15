<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = md5($_POST["pass"]);
    $host = 'localhost';
    $serverName = 'root';
    $dbPassword = ''; 
    $dbname = 'korisnici';
    $conn = mysqli_connect($host, $serverName, $dbPassword, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT * FROM podaci WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row["sifra"]) {
            $_SESSION["user"] = $row["email"]; 
            $_SESSION["name"]= $row['ime'];
            $_SESSION["club"]= $row['ime_kluba'];
            $_SESSION['pocetak']= $row['pocetak'];
            $_SESSION['kraj']= $row['kraj'];
            $_SESSION["lname"]= $row['prezime'];
            $_SESSION["user_type"] = $row["tip"]; 
            $_SESSION["email"] = $row["email"]; 
            
         
            $_SESSION["user_name"] = $row["email"]; 
            
            header("Location: index.php"); 
            exit();
        } else {
            $_SESSION["error"] = "Pogrešna lozinka. Pokušajte ponovo.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION["error"] = "Korisnik sa ovim email-om nije pronađen.";
        header("Location: login.php");
        exit();
    }

    mysqli_close($conn);
}
?>
