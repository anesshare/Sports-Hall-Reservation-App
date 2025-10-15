<?php if(isset($_GET['error']) && $_GET['error'] === 'exists') {
    echo "<script>
        alert('Vec postoji korisnik. Molimo vas probajte ponovo.');
    </script>";
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="register.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@300..800&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <div class="nav">
    <a href="index.php"><img class="logo" src="https://images.scalebranding.com/circle-a-letter-logo-modern-a-logo-565a8e3b-05a4-4025-b400-ec40a1be79ad.jpg" alt="Sportska Arena Logo"></a>
    <ul class="lista">
            <li class="navli"><a href="index.php">Pocetna</a></li>
            <li class="navli"><a href="dogadjaji.php">Dogadjaji</a></li>
            <li class="navli"><a href="onama.php">O nama</a></li>
            <li><a href="login.php"><button class="logBtn">LOG IN</button></a></li>
        </ul>
    </div>
    <div class="logindiv">
        <form class="forma" action="registracija.php" method="POST">
            <label for="">Unesite ime</label> 
            <input type="text" name="fname" id="">
            <label for="">Unesite prezime</label> 
            <input type="text" name="lname" id="">    
            <label for="">Unesite password:</label> 
            <input type="password" name="pass" id="">
            <label for="">Unesite email:</label> 
            <input type="text" name="mail" id="">
            <label for="">Unesite ime kluba: </label> 
            <input type="text" name="club" id="">
            <label for="sport">Sport kojim se klub bavi:</label>
            <select name="sport" id="sport" required>
                <option value="Kosarka">Košarka</option>
                <option value="Odbojka">Odbojka</option>
                <option value="Futsal">Futsal</option>
            </select>
            <p>Imate nalog? <a href="login.php" class="reg">Prijavite se.</a></p>
            <button class="signinBtn">Potvrdi registraciju</button>
        </form>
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
    <script src="proveraIspravnosti.js"></script>
</body>
</html>