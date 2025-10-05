<?php
extract($_POST);
require_once '../fonctions/fonction.php';
$Enseignantupdate=listEnseignantupdate($_GET['id']); 
$erreur='';
$succes='';
if(isset($modifier))
{
    if(empty($matricule) || empty($prenom) || empty($nom) || empty($telephone) || empty($mail) || empty($types) || empty($id)) {
         $erreur = "Tous les champs sont obligatoires";
    }

    elseif(preg_match('/^[a-zA-Z\s]+$/', $prenom ) && preg_match('/^[a-zA-Z\s]+$/', $nom )){
        $prenom=ucwords(strtolower($prenom));
        $nom=ucwords(strtolower($nom));
        update_Enseignant($matricule,$prenom,$nom,$telephone,$mail,$types,$_GET['id']);
        header('location:afficheEnseignant.php');
        
    // elseif(
    //     }
        }else{
        $erreur = "Erreur lors de modification";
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
    <title>Enseignant | Mise à jours</title>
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
                Modification des informations de l'Enseignant
            </div>
            <div class="card-body">
               <form action="" method="post" class="form-group">
                <div class="row">
                    <div class="col-4 ">
                        <label for="matricule">Matricule</label>
                        <input type="text" class="form-control" pattern="^\d{3}[A-Za-z]$" maxlength="4" required name="matricule" value="<?= $Enseignantupdate['matricule']   ?>">
                    </div>
                    <div class="col-4 ">
                        <label for="prenom">Prenom</label>
                        <input type="text" class="form-control" name="prenom" value="<?= $Enseignantupdate['prenom']   ?>">
                    </div>
                     <div class="col-4 ">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" name="nom" value="<?= $Enseignantupdate['nom']   ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 ">
                        <label for="telephone">Telephone</label>
                        <input type="tel" class="form-control" value="<?= $Enseignantupdate['telephone']   ?>" name="telephone" maxlength="9" >
                    </div>
                
                     <div class="col-4 ">
                     <label for="types">Types</label><br>
                     <select class="form-control"  name="types" id="types">
                        <option value=""></option>
                        <option value="titulaire">Titulaire</option>
                        <option value="missionnaire">Missionaire</option>
                        <option value="contractuelle">contractuelle</option>
                        <option selected value="<?= $Enseignantupdate['types']  ?>"><?= $Enseignantupdate['types']  ?></option>
                     </select>
                    </div>
                </div>
                <div class="row">
                <div class="col-2 offset-6 h-100 full">
                        <!-- <a href="" class="btn btn-button mt-3 fw-bold text-white btn-lg bg-info " name="valider" type="submit"> valider</a> -->
                        <input class="btn mt-3 btn-lg bg-primary btn-button text-white fw-bold "  type="submit" name="modifier" value="Modifier">
                    </div>
                </div>
   