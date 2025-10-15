<?php
session_start(); 

$host = 'localhost';
$serverName = 'root';
$dbPassword = '';
$dbname = 'korisnici';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dogadjaji.css">
    <title>Događaji - Sportska Arena</title>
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
    <div class="main">
      <?php
      $conn = mysqli_connect($host,$serverName,$dbPassword,$dbname);
      $sql = "SELECT naziv_dogadjaja, pocetak, kraj, sport,id,email   FROM podaci  WHERE pocetak IS NOT NULL   AND kraj IS NOT NULL   AND pocetak != '0000-00-00'   AND kraj != '0000-00-00'";
      $rez = mysqli_query($conn,$sql);
      while ($row = mysqli_fetch_assoc($rez)) {
        echo "<div class='cards'>";
        echo "  <h2>" . $row['naziv_dogadjaja'] . "</h2>";
        echo "  <p>Sport: " . $row['sport'] . "</p>";
        echo "  <p>Korisnik: " . $row['email'] . "</p>";
        echo "  <p>Date: " . $row['pocetak'] . " to " . $row['kraj'] . "</p>";
        echo "  <form method = 'post' action = 'obrisiDogadjaj.php'>
                     <input type='hidden' name='id' value='" . $row['id'] . "'>
                    <button class='logBtn'>Obrisi</button>
                </form>";
        echo "</div>";
    }
      ?>
      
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
                    <li><a href="#">Početna</a></li>
                    <li><a href="#">Događaji</a></li>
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
