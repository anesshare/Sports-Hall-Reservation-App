<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="indexstyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <title>Sportska Arena</title>
</head>
<body>
    <div class="main">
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
        <div class="headcontainer">
            <?php
            if((isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Korisnik')){
                ?>
               <h1><?php echo "Dobrodosli " . $_SESSION['name']; ?></h1>
                <?php
            }else{ 
            ?>
            <h1>SPORTSKA ARENA</h1>
            <?php }?>
        </div>
    </div>
    <div class="contentdiv">
    <?php
    if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Korisnik') {
        ?>
      <div class="cards">
    <h2>Podaci o korisniku</h2>
    <p><strong>Ime:</strong> <?php echo $_SESSION['name']; ?></p>
    <p><strong>Prezime:</strong> <?php echo $_SESSION['lname']; ?></p>
    <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
    <p><strong>Ime kluba:</strong> <?php echo $_SESSION['club']; ?></p>
    <form action="obrisiProfil.php"><button class='logBtn'>Obrisi profil</button></form>
</div>
        <div class="cards">
        <h2>Zakazani termini: </h2>
                <p><strong>Zakazani datum:</strong> <?php echo $_SESSION['pocetak']; ?></p>
                <p><strong>Datum isteka:</strong> <?php echo $_SESSION['kraj']; ?></p>
                <li><a href="termininp.php"><button class="logBtn">Izmeni</button></a></li>
        </div>
        <?php
    } else {
        ?>
        <div class="cards">
            <h2>MODERNI SPORTSKI OBJEKAT</h2><br>
            <p>Naša sportska arena nudi savremene uslove za uživanje u vašim omiljenim sportovima. Sa visokokvalitetnim podlogama, profesionalnom rasvetom i udobnim svlačionicama, osiguravamo najbolje iskustvo za sve posetioce.</p>
            <button class="cardbtn"><a href="onama.php">Istražite Naš Objekat</a></button>
        </div>
        <div class="cards">
            <h2>Širok Izbor Sportova</h2><br>
            <p>Bez obzira na to da li volite košarku, odbojku, futsal, kod nas ćete pronaći sve što vam je potrebno za aktivan i zabavan dan. Pored sportova, nudimo i posebne aktivnosti poput joga časova i personalnih treninga za sve uzraste i nivoe kondicije.</p>
            <button class="cardbtn"><a href="dogadjaji.php">Pogledajte Našu Ponudu Sportova</a></button>
        </div>
        <div class="cards">
            <h2>Rezervacije i Događaji</h2><br>
            <p>Zelite da odigrate utakmicu na najpovoljnijoj lokaciji? Naša arena je idealno mesto za sve vrste sportskih i društvenih događaja. Uz jednostavnu online rezervaciju, možete brzo osigurati termin ili se obratiti našem timu za posebne zahteve i organizaciju događaja.</p>
            <button class="cardbtn"><a href="login.php">Rezervišite Sada</a></button>
        </div>
    <?php } ?>
</div>
<?php
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'Korisnik') {
?>
    <div class="pricing">
        <h2>Ponude i Cene</h2>
        <div class="pricing-card">
            <h3>Jednokratna Poseta</h3>
            <p>1000 RSD</p>
        </div>
        <div class="pricing-card">
            <h3>Mjesečna Članarina</h3>
            <p>5000 RSD</p>
        </div>
        <div class="pricing-card">
            <h3>Godišnja Članarina</h3>
            <p>50,000 RSD</p>
        </div>
    </div>
<?php
} else {
    // Code for logged-in users (if needed)
}
?>

<footer class="footer">
    <div class="footer-content">
        <div class="footer-section about">
            <h3>Sportska Arena</h3>
            <p>Sportska arena pruža vrhunsko iskustvo za ljubitelje sporta. Posetite nas i otkrijte mesto gde sport i zabava postaju jedno!</p>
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
