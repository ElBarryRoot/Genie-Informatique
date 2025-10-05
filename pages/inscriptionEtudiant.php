
<?php
require_once '../fonctions/fonction.php';
extract($_POST);
$erreur='';
$succes='';
// if(etudiantexist($matricule)>0){
//     $erreur"ce matricule existe";
// }

// try 
//  {
    if(isset($enregistrer))
    {
        if(empty($matricule) || empty($prenom) || empty($nom) || empty($genre) || empty($adresse) || empty($niveau) || empty($promotion)  || empty($annee)) 
        {
            $erreur = "Tous les champs sont obligatoires";
        }elseif( verificationEtudiant($matricule)>0){
            $erreur = " ce matricule ex";
        }
        elseif(is_numeric($prenom) || is_numeric($nom))
        {
            $erreur = " Les champs nom et prenom doivent être uniquement de lettres!";
        }elseif(preg_match('/^[a-zA-Z\s]+$/', $prenom ) && preg_match('/^[a-zA-Z\s]+$/', $nom ))
        {
            $prenom=ucwords(strtolower($prenom));
            $nom=ucwords(strtolower($nom));
            InsertEtudiant($matricule,$prenom,$nom,$genre,$adresse,$niveau,$promotion,$annee);
            $succes="Inscription effectué avec succès";
        }
    }
//  }

// catch (\Throwable $th) 
//     {
//      $erreur='Verification: Mail ou Matricule existe dèjà dans le système!';
//     }




try {
    
    if(isset($valider))
    {
        if(empty($libelle)){
            $erreur = "Pour ajouter une promotion renseigner d'abord le champs ";
        }elseif( ajoutPromotion($libelle)){
            $succes="Promotion ajoutée avec succès!";
        }else {
            $erreur = "Erreur d'ajout de la promotion";
        }

    }
}catch (Throwable $th) {
    $erreur='Cette promotion existe dèjà dans le système!: ';
    
     }

    


$promotions=listePromotion();

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant | Inscription</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <script>
        src="assets/js/bootstrap.min.js"
    </script>
</head>
<body>


<style>
    body{
        background: url("../images/2.jpg");
    }
</style>

<script>
    function formatPromotionn(){
        const inputField=document.getElementById('nom_pro');
        inputField.value=inputField.value.replace(/(Promotion|)(\d+)/i, '$1 $2');
    }
</script>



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
        <div class="row">
            <div class=" offset-7 col-md-6">
                <nav class="navbar navbar-inverse">
                    <form class="navbar-form pull-right form-group" method="post"> 
                    <input type="text" style="width:172px" name="libelle" id="libelle" oninput="formatPromotionn()" class="inputsmall " placeholder="Ajouter une promotion">
                     <button type="submit" name="valider" class="btn btn-primary text-white fw-bold btn-sm">Ajout Promotion</button>
                    </form>
                </nav>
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
                    Enregistrement des Etudiants
                </div>
                <div class="card-body">
                   <form action="" method="post" class="form-group">
                    <div class="row">
                        <div class="col-4 ">
                            <label for="matricule">Matricule</label>
                            <input type="text" class="form-control" pattern="[0-9]{10}" maxlength="10" name="matricule">
                        </div>
                        <div class="col-4 ">
                            <label for="prenom">Prenom</label>
                            <input type="text" class="form-control"   name="prenom">
                        </div>
                         <div class="col-4 ">
                            <label for="nom">Nom</label>
                            <input type="text"  class="form-control"  name="nom">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 form-group ">
                            <label for="genre">Genre</label><br>
                            <select class="form-control" name="genre" id="genre">
                                <option  value="Masculin">Masculin</option>
                                <option value="Feminin">Feminin</option>
                            </select>
                        </div>
                        <div class="col-4 ">
                            <label for="adresse">Email</label>
                            <input type="email" class="form-control" name="adresse">
                        </div>
                         <div class="col-4 ">
                         <label for="niveau">Niveau</label><br>
                         <select class="form-control"  name="niveau" id="niveau">
                            <option value="Licence 1">Lecence 1</option>
                            <option value="Licence 2">Lecence 2</option>
                            <option value="Licence 3">Lecence 3</option>
                            <option value="Licence 4">Lecence 4</option>
                            <option value="Licence 4">Lecence 5</option>

                         </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 ">
                               <label for="promotion">Promotion</label>
                                <select class="form-control" name="promotion" id="" required >
                                    <?php foreach($promotions as $list): ?>
                                        <option value="<?php echo $list['id_p'] ?> "> <?= $list['nom_pro'] ?> </option>
                                    <?php endforeach;  ?>
                                </select>
                        </div>
                        <div class="col-4 ">
                            <label for="annee">Année universitaire</label>
                            <input type="text" class="form-control" name="annee">
                        </div>
                        <div class="col-4  h-100 full">
                            <!-- <a href="" class="btn btn-button mt-3 fw-bold text-white btn-lg bg-info " name="valider" type="submit"> valider</a> -->
                            <input class="btn mt-3 btn-lg bg-primary btn-button text-white fw-bold ms-4"  type="submit" name="enregistrer" value="Valider">
                            <a class="btn mt-3 btn-lg  btn-button text-white bg-primary fw-bold ms-3 " href="listeEtudiant.php"  >Afficher</a>
                        </div>
                    </div>
                   </form>
                </div>
            </div>
        </div>
      </div>
    </div>
