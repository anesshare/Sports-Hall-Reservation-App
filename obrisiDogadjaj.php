<?php
 $host = 'localhost';
 $serverName = 'root';
 $dbPassword = ''; 
 $dbname = 'korisnici';
$conn = mysqli_connect($host, $serverName, $dbPassword, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = ($_POST['id']);
    if ($id > 0) {
        // SQL upit za brisanje
        $sql =  "UPDATE podaci SET naziv_dogadjaja = NULL, pocetak = NULL, kraj = NULL WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            header("Location: upravljanjeDogadjajima.php");
        } else {
            echo "Greška pri brisanju događaja: " . mysqli_error($conn);
        }
    } else {
        echo "Nevažeći ID.";
    }
}

mysqli_close($conn);
?>
