<?php
extract($_POST);
require_once '../fonctions/fonction.php';
$Etudiantupdate=listEtudiantupdate($_GET['id']);
$erreur='';
$succes='';
if(isset($modifier))
{
    if(empty($matricule) || empty($prenom) || empty($nom) || empty($genre) || empty($adresse) || empty($niveau) || empty($promotion)) {
         $erreur = "Tous les champs sont obligatoires";
    }

    elseif(preg_match('/^[a-zA-Z\s]+$/', $prenom ) && preg_match('/^[a-zA-Z\s]+$/', $nom )){
        $prenom=ucwords(strtolower($prenom));
        $nom=ucwords(strtolower($nom));
        update_Etudiant($matricule,$prenom,$nom,$genre,$adresse,$niveau,$promotion,$_GET['id']);
        header('location:listeEtudiant.php');
        
    // elseif(
    //     }
    }else{
        $erreur = "Erreur lors de modification";
    }  
}


$promotions=listePromotion();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.min.js">
    <title>Etudiant | Mise à jours</title>
</head>
<body>


<style>
    body{
        background: url("../images/2.jpg");
    }
</style>
<div class="container-fluid  p-4">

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
                Modification des informations Etudiantes
            </div>
            <div class="card-body">
               <form action="" method="post" class="form-group">
                <div class="row">
                    <div class="col-4 ">
                        <label for="matricule">Matricule</label>
                        <input type="text" class="form-control" pattern="[0-9]{10}" maxlength="10" name="matricule" value="<?= $Etudiantupdate['matricule']   ?>">
                    </div>
                    <div class="col-4 ">
                        <label for="prenom">Prenom</label>
                        <input type="text" class="form-control" name="prenom" value="<?= $Etudiantupdate['prenom']   ?>">
                    </div>
                     <div class="col-4 ">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" name="nom" value="<?= $Etudiantupdate['nom']   ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 form-group ">
                        <label for="genre">Genre</label><br>
                        <select class="form-control" name="genre" id="genre">
                            <option  value="Masculin">Masculin</option>
                            <option value="Feminin">Feminin</option>
                            <option selected value="<?= $Etudiantupdate['genre']   ?>"><?= $Etudiantupdate['genre']  ?></option>
                        </select>
                    </div>
                    <div class="col-4 ">
                        <label for="adresse">Email</label>
                        <input type="email" class="form-control" value="<?= $Etudiantupdate['adresse']   ?>" name="adresse">
                    </div>
                     <div class="col-4 ">
                     <label for="niveau">Niveau</label><br>
                     <select class="form-control"  name="niveau" id="niveau">
                        <option value="Licence 1">Lecence 1</option>
                        <option value="Licence 2">Lecence 2</option>
                        <option value="Licence 3">Lecence 3</option>
                        <option value="Licence 4">Lecence 4</option>
                        <option selected value="<?= $Etudiantupdate['niveau']  ?>"><?= $Etudiantupdate['niveau']  ?></option>
                     </select>
                    </div>
                </div>
                <div class="row">
                </div>
                <div class="row">
                    <div class="col-4 ">
                    <label for="promotion">Promotion</label>
                            <select class="form-control" name="promotion" id="" required >
                                <?php foreach($promotions as $list): ?>
                                    <option value="<?php echo $list['id_p'] ?>"> <?= $list['nom_pro'] ?> </option>
                                <?php endforeach;  ?>
                            </select>
                    </div>
                    <div class="col-2 offset-6 h-100 full">
                        <!-- <a href="" class="btn btn-button mt-3 fw-bold text-white btn-lg bg-info " name="valider" type="submit"> valider</a> -->
                        <input class="btn mt-3 btn-lg bg-primary btn-button text-white fw-bold "  type="submit" name="modifier" value="Modifier">
                    </div>
                </div>
               </form>
            </div>
        </div>
    </div>
  </div>
</div>
</body>
</html>