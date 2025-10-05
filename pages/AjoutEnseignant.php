
<?php

    require_once '../fonctions/fonction.php';

    extract($_POST);
    $error='';
    $succes='';
    // if(Enseignantexist($matricule)>0){
    //     $erreur"ce matricule existe";
    // }
try {
    //code...
    if (isset($ajouter))
    {
        if(empty($matricule) || empty($nom) || empty($prenom) || empty($telephone) || empty($mail) || empty($types))
        {
            $error='tous les champs sont obligatoire';
        }elseif( InsertEnseignant($matricule,$prenom,$nom,$telephone,$mail,$types)>0)
                
        {
            $succes="Inscription effectué avec succès";
        }
        else{
        $error = "Erreur lors de l'insertion";
        }
        

    }
} catch (\Throwable $th) {
    $error = 'Cet enseignant existe dèjà dans le système!';
}
   

?>
<style>
        .taille {
            font-size: 20px;
        }
        body{
            background: url("../images/2.jpg");
        }
    </style>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <!-- <link rel="stylesheet" href="style.css"> -->

</head>

<style>
        .taille {
            font-size: 20px;
        }
        body{
            /* background: url("../images/2.jpg") */
        }
    </style>

<body class="bg-align-items">

    <div class="container-fluid  p-5">
    <div class="col-8 offset-2 ">
             <?php if($error !=''){ ?>
            <div class="alert text-center alert-danger text-white">
                <?php echo $error ?>
            </div>
            <?php } ?>
            <?php if($succes !=''){ ?>
            <div class="alert text-center alert-success text-white">
                <?php echo $succes ?>
            </div>
            <?php } ?>
            <div class="card card-head">
                <div class="card-head text-center bg-primary text-white fw-bold p-2">
                    Enregistrement des Enseignants
                </div>
            </div> 
            <div class="card-body bg-white p-3">
                <form action="" method="post" class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label for="matricule" class="form-label">Matricule</label>
                            <input type="text"  class="form-control" id="mat" aria-describedby="" name="matricule"pattern="^\d{3}[A-Za-z]$" maxlength="4" required >
                        </div>
                        <div class="col-4">
                            <label for="exampleInputPassword1" class="form-label">Nom
                            </label>
                            <input type="text" class="form-control" id="nom" name="nom" required >
                        </div>
                        <div class="col-4">
                            <label class="form-control-label" for="prenom">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required >
                        </div>
                    
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label class="form-control-label" for="prenom">Téléphone</label>
                            <input type="tel" class="form-control" id="" name="telephone" required >
                        </div>
                        <div class="col-4">
                            <label class="form-control-label" for="">Mail</label>
                            <input type="email" class="form-control" id="" name="mail" required >
                        </div>
                        <div class="col-4 form-group">
                            <label for="type">Type</label>
                            <select class="form-control" name="types" id="type" >
                                <option value=""></option>
                                <option value="titulaire">titulaire</option>
                                <option value="missionnaire">Missionaire</option>
                                <option value="contractuelle">Contractuelle</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-8 h-100 full form-action">
                            <input class="btn mt-3 btn-lg bg-primary btn-button text-white  "  type="submit" name="ajouter" value="Ajouter">
                            <a class="btn mt-3 btn-lg  btn-button text-white bg-primary  ms-4 " href="afficheEnseignant.php"  >Afficher</a>
                        </div>
                    </div>
                </form>
            </div>
                    
        </div> 
    </div>

    </div>
</body>
</html>
             
          