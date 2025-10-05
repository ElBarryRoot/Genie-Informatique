<?php
require_once '../fonctions/fonction.php';
extract($_POST);
$erreur='';
$succes='';
//   try 
//  {
    if(isset($enregistrer))
    {
    
    
        if(empty($matricule) || empty($motdpasse) || empty($droits) ) 
        {
            $erreur = "Tous les champs sont obligatoires";
        }
        //elseif( verificationEtudiant($matricule)>0){
        //     $erreur = " ce matricule ex";
        // }
        elseif(preg_match('/^[a-zA-Z0-9\s]+$/', $matricule ) && preg_match('/^[0-9]+$/', $motdpasse ))
        
        {
            if(etudiantexist($matricule)>0 || Enseignantexist($matricule)>0)
            {
                $matricule=ucwords(strtolower($matricule));
                $motdpass=ucwords(strtolower($motdpasse));
                Insertuser($matricule,$motdpasse,$droits);
                $succes="Inscription effectué avec succès";
            }
            
            else
            {
                $erreur="Entrer un matricule qui dans le système";
            }
            
        }
    }
    
    
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateur | Inscription</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <script>
        src="assets/js/bootstrap.min.js"
    </script>
</head>
<body>


<!-- <style>
    body{
        background: url("../images/2.jpg");
    }
</style> -->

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
             <?php if($erreur!= ''){ ?>
            <div class="alert text-center alert-danger text-white">
                <?php echo $erreur ?>
            </div>
            <?php } ?>
            <?php if($succes!= ''){ ?>
            <div class="alert text-center alert-success text-white">
                <?php echo $succes ?>
            </div>
            <?php } ?>
            <div class="card shadow">
                <div class="card-head text-center bg-primary text-white fw-bold">
                    Enregistrement des Utilisateurs
                </div>
                <div class="card-body">
                   <form action="" method="post" class="form-group">
                    <div class="row">
                        <div class="col-4 ">
                            <label for="matricule">Matricule :</label>
                            <input type="text" class="form-control"  name="matricule">
                        </div>
                        <div class="col-4 ">
                            <label for="motdpasse">Mot de passe :</label>
                            <input type="text" class="form-control"  name="motdpasse">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 form-group ">
                            <label for="droits">Droits :</label><br>
                            <select class="form-control" name="droits" id="droits">
                                <option  value=""></option> 
                                <option  value="Etudiant">Etudiant</option>
                                <option value="Enseignant">Enseignant</option>
                                <option value="Admin">Admin</option>
                                <option value="Admin">SuperAdmin</option>


                            </select>
                        </div>
            
                    </div>
                        <div class="col-4  h-100 full">
                            <!-- <a href="" class="btn btn-button mt-3 fw-bold text-white btn-lg bg-info " name="valider" type="submit"> valider</a> -->
                            <input class="btn mt-3 btn-lg bg-primary btn-button text-white fw-bold ms-4"  type="submit" name="enregistrer" value="Valider">
                            <a class="btn mt-3 btn-lg  btn-button text-white bg-primary fw-bold ms-3 " href="listeEtudiant.php"  >Afficher</a>
                        </div>
                   </form>
                </div>
            </div>
        </div>
      </div>
    </div>
