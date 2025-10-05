<?php
require_once '../fonctions/fonction.php';
extract($_POST);

$semestres= listeSemestre();


$nombreEnsTitulaire=nmbrEnsTitulaire();
$nombreContractuel=nmbrEnsContractuel();
$nombreMissionnaire=nmbrEnsMissionnnaire();
$nombreMatiere=nmbrMatiere();
$nombreFille=nmbrEtudiantFille();
$nombreGarcon=nmbrEtudiantGarcon();
$nombreEtudiantTotal=nmbrEtudiantTotal();
$nombrePromotion=nmbrPromotion();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.1-web/css/all.css">
    <title>Administrateur</title>
</head>

<body>
    <div class="container">
        <div class="menu">
            <i class="fa-solid fa-bars"></i>
        </div>
        <nav class="nav">
            <ul>
                <li><a href="#" class="logo">
                        <!-- <h2>GI</h2> -->
                    <img src="../images/logo.jpg" alt="" width="40" height="40">

                        <!-- <span class="nav-item">Tableau de bord</span> -->
                    </a></li>
                <li><a href="admin.php">
                    <i class="fas fa-house-user"></i>
                    <span class="nav-item">Home</span>
                    </a></li>
                <li><a href="" id="openModalLink">
                        <i class="fas fa-user-graduate"></i>
                        <span class="nav-item">Etudiants</span>
                    </a></li>
                <li><a href="" id="Enseignant">
                        <i class="fas fa-user"></i>
                        <span class="nav-item">Enseignants</span>
                    </a></li>
                <li><a href="" id="Emplois">
                        <i class="fas fa-solid fa-calendar-days"></i>
                        <span class="nav-item">Emplois</span>
                    </a></li>
                <li><a href="" id="Matieres">
                    <i class="fas fa-table"></i>
                    <span class="nav-item">Matières</span>
                </a></li>
                <li><a href="" id="Notes">
                    <i class="fas fa-note-sticky"></i>
                    <span class="nav-item">notes</span>
                </a></li>
                <li><a href="" id="Parametres">
                    <i class="fas fa-cogs"></i>
                    <span class="nav-item">Paramètres</span>
                </a></li>
                <li><a href="" id="Aides">
                    <i class="fas fa-question"></i>
                    <span class="nav-item">Aides</span>
                </a></li>
                <!-- <li><a href="" id="connexion">
                    <i class="fas fa-question"></i>
                    <span class="nav-item">new user</span>
                </a></li> -->
                <li><a href="../pages/deconnexion.php" class="logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="nav-item">Log out</span>
                </a></li>
            </ul>
        </nav>

        <section class="main">
            <div class="main-top">
                <h1>Administrateur</h1>
                <i class="fas fa-user-tie" id="Admin"> </i>
            </div>
            <div class="main-skills">
                <div class="card">
                    <i class="fas fa-users"></i>
                    <h3>Etudiants</h3>
                    <p>
                        <?=$nombreEtudiantTotal?>
                    </p>
                    <button><a href="../pages/listeEtudiant.php"><i class="fas fa-eye"></i></a></button>
                </div>

                <div class="card">
                    <i class="fas fa-user-graduate boy"></i>
                    <h3>Garçons</h3>
                    <p>
                        <?=$nombreGarcon?>
                    </p>
                    <button><a href="../pages/listeEtudiant_Garçon.php"><i class="fas fa-eye"></i></a></button>
                </div>

                <div class="card">
                    <i class="fas fa-graduation-cap girl"></i>
                    <h3>Filles</h3>
                    <p>
                        <?=$nombreFille?>
                    </p>
                    <button><a href="../pages/listeEtudiant_Filles.php"><i class="fas fa-eye"></i></a></button>
                </div>

                <div class="card">
                    <!-- <i class="fas fa-hourglass-end"></i> -->
                    <i class="fas fa-stairs"></i>
                    <h3>Promotions</h3>
                    <p>
                        <?=nmbrPromotion()?>
                    </p>
                    <button><a href="../pages/listePromotion.php"><i class="fas fa-eye"></i></a></button>
                </div>
            </div>

            <section class="recent">
                <!-- <h1>Récents</h1> -->
                <div class="recent-box">
                    <ul>
                        <li>Enseignants Tittulaires</li>
                    </ul>
                    <div class="prof">
                        <p>
                            <?= $nombreEnsTitulaire ?>
                        </p>
                        <button class="nb-button"><a href="../pages/afficheEnseignant_titulaire.php"><i class="fas fa-eye"></i></a></button>
                    </div>
                </div>
                <div class="recent-box">
                    <ul>
                        <li>Enseignants missionnaires</li>
                    </ul>
                    <div class="prof">
                    <p>
                            <?=$nombreMissionnaire?>
                    </p>
                        <button class="nb-button"><a href="../pages/afficheEnseignant_missionnaire.php"><i class="fas fa-eye"></i></a></button>
                    </div>
                </div>
                <div class="recent-box">
                    <ul>
                        <li>Enseignants contractuelles</li>
                    </ul>
                    <div class="prof">
                    <p>
                            <?= $nombreContractuel?>
                    </p>
                        <button class="nb-button"><a href="../pages/afficheEnseignant_contractuel.php"><i class="fas fa-eye"></i></a></button>
                    </div>
                </div>
                <div class="recent-box">
                    <ul>
                        <li>Matières</li>
                    </ul>
                    <div class="prof">
                    <p>
                            <?=$nombreMatiere?>
                    </p>
                        <button class="nb-button"><a href="../pages/listeMatiere.php"><i class="fas fa-eye"></i></a></button>
                    </div>
                </div>
            </section>
        </section>
    </div>

    <!-- Modal compte admin-->
    <div id="modal-admin" class="modal">
        <div class="modal-content admin">
            <div class="formulaire">
                <h2>Vos informations</h2>
                <form action="">
                    <!-- <label for="">Nom</label> -->
                    <input type="text" class="input" placeholder="Nom"><br>
                    <!-- <label for="">Prénom</label> -->
                    <input type="text" class="input" placeholder="Prénom"><br>
                    <!-- <label for="">Téléphone</label> -->
                    <input type="text" class="input" placeholder="Telephone"><br>
                    <!-- <label for="">Mot de passe</label> -->
                    <input type="password" class="input" placeholder="Mot de passe"> <br>
                    <input type="submit" value="Modifier">
                    <input type="reset" value="Annuler">
                    <a href="admin.html" class="back"
                        style="margin: 0; padding: 0px; border: none; width: 20%; background-color: inherit; margin-left: 10px;">Retour</a>
                </form>
            </div>
        </div>
    </div>

    
    <!-- Modal compte user-->
    <div id="connexion-user" class="modal">
    <div class="modal-content admin">
            <div class="formulaire">
                <h2>Vos informations</h2>
                <form action="">
                    <!-- <label for="">Nom</label> -->
                    <input type="text" class="input" placeholder="Nom"><br>
                    <!-- <label for="">Prénom</label> -->
                    <input type="text" class="input" placeholder="Prénom"><br>
                    <!-- <label for="">Téléphone</label> -->
                    <input type="text" class="input" placeholder="Telephone"><br>
                    <!-- <label for="">Mot de passe</label> -->
                    <input type="password" class="input" placeholder="Mot de passe"> <br>
                    <input type="submit" value="Modifier">
                    <input type="reset" value="Annuler">
                    <a href="admin.html" class="back"
                        style="margin: 0; padding: 0px; border: none; width: 20%; background-color: inherit; margin-left: 10px;">Retour</a>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Etudiant-->
    <div id="modal" class="modal">
        <div class="modal-content">
            <h2>Etudiants</h2>
            <hr>
            <div class="div-cont">
                <h3>Choisissez une action:</h3>
                <a href="../pages/inscriptionEtudiant.php" class="btn">Ajouter</a>
                <a href="../pages/listeEtudiant.php" class="btn">Afficher</a>
                <a href="../imprimable/etudiant.php" class="btn">Imprimer</a>
                <a href="admin.php" class="Retour">Annuler</a>
            </div>
        </div>
    </div>
    <!-- Modal Enseignants-->
    <div id="modal-Ensei" class="modal">
        <div class="modal-content">
            <h2>Enseignants</h2>
            <hr>
            <div class="div-cont">
                <h3>Choisissez une action:</h3>
                <a href="../pages/AjoutEnseignant.php" class="btn">Ajouter</a>
                <a href="../pages/afficheEnseignant.php" class="btn">Afficher</a>
                <a href="../imprimable/enseignant.php" class="btn">Imprimer</a>
                <a href="admin.php" class="Retour">Annuler</a>
            </div>
        </div>
    </div>

    <!-- Modal Emplois-->
    <div id="modal-Emplois" class="modal">
        <div class="modal-content">
            <h2>Emplois</h2>
            <hr>
            <div class="div-cont">
                <h3>Choisissez une action:</h3>
                <a href="../pages/AjoutEmploi.php" class="btn">Ajouter</a>
                <a href="../pages/afficheEmploi.php" class="btn">Afficher</a>
                <a href="../pages/emploiparSemestre.php" class="btn">Imprimer</a>
                <a href="admin.php" class="Retour">Annuler</a>
            </div>
        </div>
    </div>
    <!-- Modal Notes-->

    <div id="modal-Notes" class="modal">
        <div class="modal-content">
            <h2>Notes</h2>
            <hr>
            <div class="div-cont">
                <h3>Choisissez une action:</h3>
                <a href="../pages/enregistrement_Note.php" class="btn">Insertion</a>
                <a href="../pages/afficheNote.php" class="btn">Afficher</a>
                <a href="../pages/noteparmatiere.php" class="btn">Imprimer</a>
                <a href="admin.php" class="Retour">Annuler</a>
            </div>
        </div>
    </div>

            <!-- Modal Matières-->

    <div id="modal-Matieres" class="modal">
        <div class="modal-content">
            <h2>Matières</h2>
            <hr>
            <div class="div-cont">
                <a href="../pages/Ajoutmatiere.php" class="btn">Insertion</a>
                <a href="../pages/listeMatiere.php" class="btn">Afficher</a>
                <form action="../imprimable/impmatiere.php" method="post" class="form-group" class="formul" >
                    <div class="row d-flex">
                        <!-- <div class="row text-center">
                           <div class="col-4 offset-4">
                           <h6>Choisissez un semestre</h6>
                           </div>
                        </div> -->
                        
                        <div class="formul">
                            <!-- <label class="form-label p-3" for="semestre">Choisissez un semestre</label></br> -->
                            <select class="form-control mb-2" name="semestre" id="" required >
                            <?php foreach($semestres as $list): ?>
                                <option value="<?php echo $list['id_se'] ?> "> <?= $list['libelle'] ?> </option>
                                <?php endforeach;  ?>
                            </select>
                        </div>
                        <div class="col-4">
                            <button class="btn btn-primary text-white mt-5" type="submit" name="valider">Imprimer</button>
                        </div>
                    </div>
                </form>
                <a href="admin.php" class="Retour">Annuler</a>
            </div>
        </div>
    </div>

    <!-- Modal Paramètres-->

    <div id="modal-param" class="modal">
        <div class="modal-content">
            <h2>Paramètres</h2>
            <hr>
            <div class="div-cont">
                <h3>Choisissez une action:</h3>
                <a href="" class="btn">Sauvegardes</a>
                <a href="" class="btn">Historiques</a>
                <!-- <a href="" class="btn">Imprimer</a> -->
                <a href="" class="Retour Fermer-param">Annuler</a>
            </div>
        </div>
    </div>

    <!-- Modal d'aides -->
    <div id="modal-aide" class="modal" >
        <div class="aide-content">
            <button class="Fermer"><a href="">Fermer</a></button>
            <h2>Aides pour la navigation</h2>
            <h3> 1- Tableau de bord</h3>
            <div>
                en tant qu'administrateur Vous avez accées a tout a savoir ceux qui concerne toutes les entités du site. 
                Ces entités sont présentées dans ce tableau de bord(Etudiant, Enseignants, Emplois, notes, Matières).
            </div>
            <h3>2- navigation</h3>
            <div>
                la navigation concerne essentiellement ces liens, quant nous prénons chaque liens elle sont caractérisées par des actions comme ajouter, modifier, afficher, imprimer et chaque liens est specialisé c'est à dire 
                si vous prenez l'Enseignants vous ne verrez pas les choses concernants l'étudiants avec un disign très fluide et facile a naviger avec la précision de chaque actions qui se trouve dans le site <br>
                <img src="../images/nav.PNG" alt=""> <br> <br>
                et voici quelques exemples d'action, on va vous montrer un apperçu sur les formulaires pour voir a quoi s'attendre, mieux vaut prévenir que guerir. <br> <br>
                <img src="../images/Capture.PNG" alt="">
            </div>
            <h3>3- compte</h3>
            <div>
                quand vous cliquez sur le logo, c'est pour envoyer les informations de votre compte, au cas ou si vous voulez modifier on vous donne la possibilité. <br>
                <img src="../images/compte.PNG" alt=""> <br>
            </div>
            <h3>4- Paramètres</h3>
            <div>
                Dans les paramètres nous trouvons ce que nous appelons une Sauvegarde et une Historique, la Sauvegarde elle consiste a sauvegarder toutes les informations
                se trouvant dans la base de données en cas d'attaque et l'Historique indique la connexion de chaque utilisitateur, et le moment de chaque déconnexion ainsi que
                les actions qu'il a fait dans le site. <br>
                <img src="../images/param.PNG" alt="">
            </div>
            <h3>5- Déconnexion</h3>
            <div>
                Le boutton de déconnexion permet de se deconneter du site web c'est à dire sortir dans le site.
                <br>
                <img src="../images/deconnexion.PNG" alt="">
            </div>
        </div>
    </div>
    
    <script src="admin.js"></script>
</body>

</html>