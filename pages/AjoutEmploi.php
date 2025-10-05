<?php
require_once '../fonctions/fonction.php';
// $tableau=listeEmploi();
// $valeur=InsertEmploi();
// $tableau->get_result();
// $resultat=array_search($valeur,$tableau);
extract($_POST);
$erreur='';
$succes='';
$promotions = listePromotion();
$semestres = listeSemestre();
$matieres = listeMatiere();

if(isset($ajouter))
{
    if(empty($promotion) || empty($semestre) || empty($jour) || empty($heure) || empty($salle) || empty($matiere)) {
         $erreur = "Tous les champs sont obligatoire";
    }
    elseif($sql='SELECT * FROM emploi where jour=:jour && salle=:salle && heure=:heure')
    {
        $pdo=bdd();
        $affiche=$pdo->prepare($sql);
        $affiche->execute([
            ':jour'=>$jour,
            ':salle'=>$salle,
            ':heure'=>$heure
            
        ]);
        if($affiche->rowCount() >0)
        {
            $erreur ="ce creneau est déjà occupé";
        }
        elseif(InsertEmploi($promotion,$semestre,$jour,$heure,$salle,$matiere)>0)
        {
             $succes="Inscription effectué avec succès";
        }
        else{
        $erreur = "Erreur lors de l'insertion";
        }  
    }
   

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <title>emploi</title>
</head>
<body>

<style>
    body{
        background: url("../images/2.jpg");
    }
</style>
    <div class="container-fluid p-5">
        <div class="row mt-4">
            <div class="col-12 ">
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
                <div class="card card-shadow">
                    <div class="card-head text-center bg-primary text-white fw-bold">
                        <div class="row">
                                <div class="col-11 fw-bold text-center mt-2">
                                EMPLOI DU TEMPS
                                </div>
                                <div class="col-1">
                                    <a href="../Menu_admin/admin.php" class="btn btn-button bg- text-white  bg-secondary " name="retour" type="submit">Home</a>
                                </div>
                        </div>
                        </div>
                    <div class="card-body">
                    <form action="" method="post" class="form-group">
                        <div class="row">
                            <div class="col-4 form-group">
                                <label for="promotion">Promotion</label>
                                <select class="form-control" name="promotion" id="" required >
                                    <?php foreach($promotions as $list): ?>
                                        <option value="<?php echo $list['id_p'] ?> "> <?= $list['nom_pro'] ?> </option>
                                    <?php endforeach;  ?>
                                </select>
                            </div>
                            <div class="col-4 form-group ">
                                <label for="semestre">semestre</label>
                                <select class="form-control" name="semestre" id="" required >
                                    <?php foreach($semestres as $list): ?>
                                        <option value="<?php echo $list['id_se'] ?> "> <?= $list['libelle'] ?> </option>
                                    <?php endforeach;  ?>
                                </select>
                            </div>
                            <div class="col-4 form-group ">
                                <label for="nom">Jours</label><br>
                                <select class="form-control" name="jour" id="jour">
                                    <option value=""></option>
                                    <option  value="Lundi">Lundi</option>
                                    <option value="Mardi">Mardi</option>
                                    <option value="Mercredi">Mercredi</option>
                                    <option value="Jeudi">Jeudi</option>
                                    <option value="Vendredi">Vendredi</option>
                                    <option value="Samedi">Samedi</option>
                                    <option value="Dimanche">Dimanche</option>
                                </select>
                            </div>
                        </div>
                            <div class="row">
                                <div class="col-4">
                                    <label for="heure">Heure</label><br>
                                    <input type="text" class="form-control"  name="heure">
                                </div>
                                <div class="col-4 form-group ">
                                    <label for="nom">Salle</label><br>
                                    <select class="form-control" name="salle" id="salle">
                                        <option value=""></option>
                                        <option  value="salle 1">salle 1</option>
                                        <option value="salle 2">salle 2</option>
                                        <option value="salle 3">salle 3</option>
                                        <option value="salle 4">salle 4</option>
                                    </select>
                                </div>
                                <div class="col-4 form-group">
                                <label for="matiere">Matiere</label>
                                <select class="form-control" name="matiere" id="" required >
                                    <?php foreach($matieres as $list): ?>
                                        <option value="<?php echo $list['id_matiere'] ?> "> <?= $list['nom_mat'] ?> </option>
                                    <?php endforeach;  ?>
                                </select>
                            </div>
                                <div class="col-4 offset-8 h-100 full">
                                    <input class="btn mt-3 btn-lg bg-primary btn-button text-white ms-5"  type="submit" name="ajouter" value="Ajouter">
                                    <a class="btn mt-3 btn-lg  btn-button text-white bg-primary  ms-5" href="afficheEmploi.php"  >Afficher</a>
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