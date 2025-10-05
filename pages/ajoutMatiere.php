<?php
require_once '../fonctions/fonction.php';



$erreur='';
$succes='';
$prof = listeEnseignant();
$semestre = listeSemestre();



if(isset($_POST['ajouter'])){

    extract($_POST);

    

    if(empty($mat) || empty($enseignant) || empty($semestreA)) {
        $erreur = "Tous les champs sont obligatoire";
    }
   else{
    if (ajoutMatiere($enseignant,$mat,$semestreA)>0) {
        $succes='Enregistrement effectuer avec succès';
    }
    else {
        $erreur='erreur de l\'enregistrement';
    }
    
    
   }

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
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <title>Ajout | Matiere</title>
</head>
<body>

<style>
    body{
        background: url("../images/2.jpg");
    }
</style>
   
    <div class="container p-5">
        <div class="card card-shadow">
            <div class="card-head text-center bg-primary text-white fw-bold">
                <div class="row">
                    <div class="col-8 offset-2 fw-bold text-center mt-1">
                    AJOUTER UNE NOUVELLE MATIERE
                    </div>
                    <div class="col-2">
                        <a href="../Menu_admin/admin.php" class="btn btn-button bg- text-white  bg-secondary " name="retour" type="submit">Home</a>
                    </div>
                                
                </div>
            </div>
            <div class="card-body">
                <form action="" method="post" class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label for="nom_mat">libellé</label>
                            <input type="text" class="form-control" name="mat"  >
                        </div>
                        <div class="col-4">
                            <label for="prof charger du cours">prof charger du cours</label>
                            <select class="form-control" name="enseignant" id="" required >
                                <?php foreach($prof as $list): ?>
                                    <option value="<?php echo $list['id'] ?> "> <?= $list['nom'].' '.$list['prenom']; ?> </option>
                                <?php endforeach;  ?>
                            </select>
                        </div>
                    
                        <div class="col-4">
                            <label for="semestre">Semestre</label>
                            <select class="form-control" name="semestreA" id="" required >
                                <?php foreach($semestre as $list): ?>
                                    <option value="<?php echo $list['id_se'] ?> "> <?= $list['libelle'] ?> </option>
                                <?php endforeach;  ?>
                            </select>
                        </div>
                    </div>
            
                    <div class="row">
                        <div class="col-4 offset-8 h-100 full mt-2">
                            <input class="btn mt-3 btn-lg bg-primary btn-button text-white ms-5 h-70"  type="submit" name="ajouter" value="Ajouter">
                            <a class="btn mt-3 btn-lg  btn-button text-white bg-primary  ms-5 " href="listeMatiere.php"  >Afficher</a>
                        </div>
                        <!-- <div class="col-2">
                            <a href="" class="btn btn-button bg- fw-bold  mt-3 text-white btn-lg bg-dark " name="retour" type="submit"> retour</a>
                        </div> -->
                    </div>
                </form>
            </div>
            
        </div>
     
    </div>
</body>
</html>