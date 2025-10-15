<?php
session_start(); // Pokreće sesiju

// Baza podataka
$host = 'localhost';
$serverName = 'root';
$dbPassword = ''; 
$dbname = 'korisnici';
$conn = mysqli_connect($host, $serverName, $dbPassword, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Upit za preuzimanje zauzetih termina
$sql = "SELECT pocetak, kraj FROM podaci WHERE pocetak IS NOT NULL AND kraj IS NOT NULL";
$result = mysqli_query($conn, $sql);

$zauzetiTermini = [];
while ($row = mysqli_fetch_assoc($result)) {
    $zauzetiTermini[] = [
        "start" => $row['pocetak'],
        "end" => $row['kraj']
    ];
}

// Zatvaranje konekcije
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <title>Sportska arena</title>
</head>
<body>
    <div class="nav">
        <a href="index.php"><img class="logo" src="https://images.scalebranding.com/circle-a-letter-logo-modern-a-logo-565a8e3b-05a4-4025-b400-ec40a1be79ad.jpg" alt="Sportska Arena Logo"></a>
        <ul class="lista">
            <li class="navli"><a href="index.php">Pocetna</a></li>
            <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Administrator'): ?>  
                <li class="navli"><a href="upravljanjeDogadjajima.php">Upravljajte događajima</a></li>
            <?php elseif (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Korisnik'): ?>
                <li class="navli"><a href="termininp.php">Zakažite događaj</a></li>
            <?php else: ?>
                <li class="navli"><a href="dogadjaji.php">Događaji</a></li>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_name'])): ?>
                <li class="navli">Korisnik: <?php echo htmlspecialchars($_SESSION['name']); ?></li>
                <li><a href="logout.php"><button class="logBtn">LOG OUT</button></a></li>
            <?php else: ?>
                <li class="navli"><a href="onama.php">O nama</a></li>
                <li><a href="login.php"><button class="logBtn">LOG IN</button></a></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="logindiv">
        <form action="terminvalidation.php" class="forma" method="POST">
            <h1>Zakazivanje termina</h1>
            <label for="name">Ime i prezime:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_SESSION['name'] . ' ' . $_SESSION['lname']); ?>" readonly>

            <label for="email">Email adresa:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>

            <label for="nazivDog">Naziv događaja:</label>
            <input type="text" id="nazivDog" name="nazivDog" required placeholder="Naziv klubova koji igraju ili obavljaju trening">

            <label for="event_date_start">Datum početka događaja:</label>
            <input type="date" id="event_date_start" name="pocetak" required>

            <label for="event_date_end">Datum isteka događaja:</label>
            <input type="date" id="event_date_end" name="kraj" required>

            <button class="signinBtn">Potvrdi rezervaciju</button>
        </form>

        <script>
             const zauzetiTermini = <?php echo json_encode($zauzetiTermini); ?>;
        </script>
        <script src="uredjenostDatuma.js"></script>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section about">
                <h3>Sportska Arena</h3>
                <p>
                    Sportska arena pruža vrhunsko iskustvo za ljubitelje sporta. Posetite nas i otkrijte mesto gde sport i zabava postaju jedno!
                </p>
            </div>
            <div class="footer-section links">
                <h3>Korisni Linkovi</h3>
                <ul>
                    <li><a href="index.html">Početna</a></li>
                    <li><a href="dogadjaji.html">Događaji</a></li>
                    <li><a href="#">O nama</a></li>
                    <li><a href="#">Kontakt</a></li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3>Kontakt</h3>
                <p><i class="fas fa-phone"></i> +381 64 123 4567</p>
                <p><i class="fas fa-envelope"></i> info@sportska-arena.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Beograd, Srbija</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2024 Sportska Arena | Sva prava zadržana.
        </div>
    </footer>
</body>
</html>
