
<?php 
session_start();
extract($_POST);
require_once '../fonctions/fonction.php';
if(isset($valider))
{

    if(empty($matricule) ||  empty($motdpasse) )
    {
        $error="champs obligatoires!";
        $errors['matricule']="le matricule est obligatoire";
        // $errors['email']="le mail est obligatoire";
        $errors['motdpasse']="le mot de passe est obligatoire";
    }else{
       if(connexion($matricule,$motdpasse)>0)
       {
            $_SESSION['matricule']=$matricule;
            header('location:../Menu_admin/admin.php');
       }else{
        $error="Information incorrecte";
       }
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.min.js"> -->
    <title>Formulaire anime 2</title>
    <link rel="stylesheet" href="connexion.css">
</head>
<body>
    <div class="container">
        <form action="" method="post">
            <div class="content-left">
                <h2 class="title">Authentification</h2>
                <div class="row">
                    <div class="col-8 offset-2">
                    <?php if(isset($error)) :?>
                        <span><?= $error ?></span>
                        <?php endif ; ?>
                    </div>
                </div>
                <div class="box">
                    <input type="text" name="matricule" placeholder="Matricule">
                    <?php if( isset($errors['matricule'])) :?>
                        <span class="text-danger "><?= $errors['matricule'] ?></span>
                    <?php endif ; ?>
                </div>

                <!-- <div class="box">
                    <input type="email" name="email" placeholder="Addresse email">
                    <?php if( isset($errors['email'])) :?>
                        <span class="text-danger "><?= $errors['email'] ?></span>
                    <?php endif ; ?>
                </div> -->

                <div class="box">
                    <input type="password" name="motdpasse" placeholder="Mot de passe">
                    <?php if( isset($errors['motdpasse'])) :?>
                        <span class="text-danger "><?= $errors['motdpasse'] ?></span>
                    <?php endif ; ?>
                </div>

                <div class="box back">
                <!-- <a href="../Menu_admin/admin.php"><input type="submit" na  value="Connexion"></a> -->
                <input class="btn mt-3 btn-primary btn-sm"  type="submit" name="valider" value="se connecter">
                <input class="btn mt-3 btn-primary btn-sm"  type="reset" name="valider" value="Annuler">

                    <div class="box">
                        <a href="accueil.php">Accueil</a>
                    </div>
                </div>
            </div>
        </form>
        <div class="content-right"> 
            <h1>Bienvenue !</h1>
            <!-- <p>Soyez les bienvenues chez nous  'GouverTech' le gourou de la technologie moderne</p>
            <p> Pour vous servir</p> -->
        </div>
    </div>
</body>
</html>