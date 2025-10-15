<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $naziv = $_POST["nazivDog"]; 
    $datPoc = $_POST['pocetak']; 
    $datKraj = $_POST['kraj']; 


    $host = 'localhost';
    $serverName = 'root';
    $dbPassword = '';
    $dbname = 'korisnici';

    
    $conn = mysqli_connect($host, $serverName, $dbPassword, $dbname);

    if (!$conn) {
        die("Greška prilikom povezivanja sa bazom: " . mysqli_connect_error());
    }

    // Dobijanje email-a iz sesije
    session_start();
    $email = $_SESSION['email'];


    $sql = "UPDATE podaci SET naziv_dogadjaja = '$naziv', pocetak = '$datPoc', kraj = '$datKraj' WHERE email = '$email';";

   
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Greška prilikom ažuriranja podataka: " . mysqli_error($conn);
    }

    mysqli_close($conn);

} elseif ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Dobijanje svih zauzetih termina za prikaz u JavaScript-u
    header('Content-Type: application/json');

    $host = 'localhost';
    $serverName = 'root';
    $dbPassword = '';
    $dbname = 'korisnici';

    // Konekcija na bazu
    $conn = mysqli_connect($host, $serverName, $dbPassword, $dbname);

    // Provera konekcije
    if (!$conn) {
        die("Greška prilikom povezivanja sa bazom: " . mysqli_connect_error());
    }

    $sql = "SELECT pocetak AS start, kraj AS end FROM podaci";
    $result = mysqli_query($conn, $sql);

    $terms = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $terms[] = $row;
        }
    }

    // Slanje podataka u JSON formatu
    echo json_encode($terms);

    // Zatvaranje konekcije
    mysqli_close($conn);
}
?>
