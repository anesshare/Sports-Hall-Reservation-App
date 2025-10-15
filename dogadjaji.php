<?php
session_start(); // Start the session

// Set the user type (admin/customer/unregistered) if it's not already set
if (!isset($_SESSION['user_type'])) {
    $_SESSION['user_type'] = 'unregistered'; // Default is unregistered user
}

// Set the user name for display if logged in
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dogadjaji.css">
    <title>Document</title>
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
        <div class="cards">
            <h2>Košarkaški Turnir "Sportska Arena 2024"</h2>
            <p>Datum: 18. decembar 2024.</p>
            <p>Pridružite nam se na uzbudljivom košarkaškom turniru na kojem se takmiče najbolji timovi iz regiona. Biće to pravo sportsko nadmetanje sa puno adrenalina i neverovatnih poteza!</p>
        </div>
        <div class="cards">
            <h2>Odbojkaški Meč: "Bitka za Prvenstvo"</h2>
            <p>Datum: 20. decembar 2024.</p>
            <p>Očekuje vas dinamičan odbojkaški meč između vrhunskih timova. Dođite da podržite vaše favorite u borbi za titulu prvaka!"</p>
        </div>
        <div class="cards">
            <h2>Futsal Turnir "Sportska Arena 2024"</h2>
            <p>Datum: 22. decembar 2024.</p>
            <p>Brzi futsal susreti, mnogo golova i strastvena takmičenja! Ne propustite priliku da uživate u uzbudljivim mečevima i atmosferi koja ne prestaje!</p>
        </div>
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
