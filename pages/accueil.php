<!DOCTYPE html>
<html lang="FR-fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="src/app.js" defer></script>
    <title>G-info</title>
</head>
<body>
    <head class="head">
        <header>
            <!-- menu responsive -->
             <div class="menu_toggle">
                <span></span>
             </div>
            <div class="logo">
                <!-- <P><span>GI</span></P> -->
                 <img src="../images/logo.jpg" alt="" width="40" height="40">
            </div>
            <ul class="menu">
                <li><a href="#home">Accueil</a></li>
                <li><a href="#about">A propos</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <button class="login"> <a href="connexion.php">Connexion</a></button>
        </header>
    </head>
    <!-- corps les sections -->
    <section class="home" id="home">
        <div class="content">
            <h1>Dépatement Génie Informatique</h1> <br>
            <p>Bienvenue sur notre plateforme</p>
        </div>
        <div class="homeImage"></div>
    </section>
    <section class="about">
        <h1 id="about">A propos</h1>
        <div class="small-about">
            <div class="about-content">
                <!-- <img src="images/IMG_6621.JPG" alt=""> -->
                 <h2>Developpement(Data base & Web)</h2>
                <p>
                    Dans l’aube numérique de notre ère, l’informatique offre un vaste océan de possibilité, ouvrant des horizons à dis n’explorer cette technologie permet une communication instantanée, un accès facile à l’information ainsi que le stockage, la manipulation et la transmission efficace des données .
                </p> <br> <br>
                <img src="../images/home2.jpg" alt="image d'un developpeur">
            </div>
            <div class="about-content">
                <!-- <img src="images/IMG_6621.JPG" alt=""> -->
                <h2>Réseau Informatique</h2>
                <p>
                    Pour le département Génie Informatique l’intégration de solution technique  qui  est devenue indispensable pour résoudre des défis spécifique et optimisé ses activités  notre projet consiste la mise en place d’une application web survenu pour répondre aux besoins spécifiques de cette direction en offrant une gestion complète des activités. 
                </p> 
                <img src="../images/dep.JPG" alt="">
            </div>
        </div>
    </section>
    <section class="contact">
        <h1 id="contact">Contactez-nous !</h1>
         <div class="big-contact">
            <div class="les-contacts">
                <div class="email">
                    <img src="../images/mail.jpeg" width="70" height="70" alt="">
                    <h2>Email</h2>
                    <p><a href="mailto:Touré@gmail.com" target="_blank">Contactez nous par mail</a></p>
                </div>
             </div>
             <div class="les-contacts">
                <div class="email">
                    <img src="../images/tel.png" width="70" height="70" alt="">
                    <h2>Téléphone</h2>
                    <p>621 22 34 63</p>
                </div>
             </div>
             <div class="les-contacts">
                <div class="email">
                    <img src="../images/addresse.jpeg" width="70" height="70" alt="">
                    <h2>Adresse</h2>
                    <p>Mamou Télico</p>
                </div>
             </div>
         </div>
    </section>
    <footer>genie-informatique de mamou copyright 2024</footer>
</body>
</html>