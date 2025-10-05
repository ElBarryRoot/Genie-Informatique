<?php
// print_r($_POST);
extract($_POST);
require_once '../fonctions/fonction.php';
$Enseignantupdate= listEmploiupdate($_GET['id']);
// print_r($Enseignantupdate);
$id=$_GET['id'];
// echo $id;
$prof = listePromotion();
$semestres = listeSemestre();
$mati=listeMatiere();
$erreur='';
$succes='';
if(isset($modifier))
{
    if(empty($promotion) || empty($semestre) || empty($jour) || empty($heure) || empty($salle) || empty($matiere)) {
         $erreur = "Tous les champs sont obligatoires";
    }
    else{
        
            $jour=ucwords(strtolower($jour));
            update_Emploi($promotion,$semestre,$jour,$heure,$salle,$matiere,$id);
            header('location:afficheEmploi.php');
    }  
}
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.min.js">
    <title>Emploi | Mise à jours</title>
</head>
<body>


<style>
    body{
        background: url("../images/2.jpg");
    }
</style>
<div class="container-fluid  p-4 table-container">

<div class="row">
    <div class="offset-2 col-8">
        <?php if($erreur !=''){ ?>
        <div class="alert text-center alert-danger text-white">
            <?php echo $erreur;
            $erreur ='';
             ?>
        </div>
        <?php } ?>
        <?php if($succes !=''){ ?>
        <div class="alert text-center alert-success text-white">
            <?php echo $succes ; 
            $succes='';
            ?>
        </div>
        <?php }  ?>


    </div>
</div>
  <div class="row mt-4">
    <div class="col-8 offset-2">
         <?php if($erreur !=''){ ?>
        <div class="alert text-center alert-danger text-white">
            <?php echo $erreur ?>
        </div>
        <?php } ?>
        <?php if($succes !=''){ ?>
        <div class="alert text-center alert-success text-white">
            <?php echo $succes ?>
        </div>
        <?php } ?>
        <div class="card shadow">
            <div class="card-head text-center bg-primary text-white fw-bold">
                Modification emploi
            </div>
            <div class="card-body">
               <form action="" method="post" class="form-group">
                <div class="row">
                    <div class="col-4 ">
                        <label for="promotion">Promotion</label>
                        <input type="text" class="form-control" maxlength="" required name="promotion" value="<?= $Enseignantupdate['id_pro']   ?>">
                    </div>
                    <div class="col-4 ">
                        <label for="nom">semestre</label>
                        <input type="text" class="form-control"  required name="semestre" value="<?= $Enseignantupdate['id_semestre']   ?>">
                    </div>
                    <div class="col-4 ">
                        <label for="prenom">jour</label>
                        <input type="text" class="form-control" maxlength="" required name="jour" value="<?= $Enseignantupdate['jour']?>">
                    </div>
                </div>
                <div class="row">
                    <dov class="col-4">
                        <label for="prenom">heure</label>
                        <input type="text" class="form-control" maxlength="" required name="heure" value="<?= $Enseignantupdate['heure']?>">
                    </dov>
                    <dov class="col-4">
                        <label for="prenom">salle</label>
                        <input type="text" class="form-control" maxlength="" required name="salle" value="<?= $Enseignantupdate['salle']?>">
                    </dov>
                    <dov class="col-4">
                        <label for="prenom">matiere</label>
                        <input type="text" class="form-control" maxlength="" required name="matiere" value="<?= $Enseignantupdate['matiere']?>">
                    </dov>
                </div>
                <div class="row">
                <div class="col-2 offset-6 h-100 full">
                        <!-- <a href="" class="btn btn-button mt-3 fw-bold text-white btn-lg bg-info " name="valider" type="submit"> valider</a> -->
                        <input class="btn mt-3 btn-lg bg-primary btn-button text-white fw-bold "  type="submit" name="modifier" value="Modifier">
                    </div>
                </div>
   