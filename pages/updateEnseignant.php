

<?php
extract($_POST);
require_once '../fonctions/fonction.php';
$listEnsUpdate= listEnseignantupdate($_GET['id']);

$erreur='';
$succes='';
// try {
if(isset($ajouter))
{
    if(!preg_match('/^[0-9]{3}[A-Z]{1}$/', $matricule))
        {
        $erreur='Le format du matricule est invalide, il doit se composer de trois chiffres et une lettre majuscule!';
        }elseif(empty($matricule) || empty($prenom) || empty($nom) || empty($tel) || empty($email) || empty($types)) {
         $erreur = "Tous les champs sont obligatoires";
        }elseif(update_Enseignant($matricule,$prenom,$nom,$tel,$email,$types, $_GET['id']))
        { 
            $succes="Inscription effectué avec succès";
            header('location:afficheEnseignant.php');
        }else{
            $erreur="erreur de modification";
        }
    
        // else{
        // $erreur = " Les champs nom et prenom doivent être uniquement de lettres";
        // }  
}

// } catch (\Throwable $th) {
//     $erreur='Telephone ou Email existe dèjà dans le système!';
// }


// if(!preg_match('/^[0-9]{9}+$/', $tel )){
//     $erreur = 'Le numéro de telephone doit se composer que de 9 chiffres ';
// }


?>



<!DOCTYPE >
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../assets/css/bootstrap.css">
        <link rel="stylesheet" href="../assets/js/bootstrap.js">
        <title>Enseignant | Mise à jours</title>
    </head>
    <body>
        
        <div class="container-fluid  p-4">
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
                        <div class="card-head text-center bg-info text-white fw-bold">
                            Modification des Enseignants
                        </div>
                        <div class="card-body">
                        <form action="" method="post" class="form-group">
                            <div class="row">
                                <div class="col-4 ">
                                    <label for="matricule">Matricule</label>
                                    <input type="text" class="form-control"  maxlength="4" name="matricule" value="<?php echo $listEnsUpdate['matricule'] ?>">
                                </div>
                                <div class="col-4 ">
                                    <label for="prenom">Prenom</label>
                                    <input type="text" class="form-control"   name="prenom" value="<?php echo $listEnsUpdate['prenom'] ?>">
                                </div>
                                <div class="col-4 ">
                                    <label for="nom">Nom</label>
                                    <input type="text"  class="form-control"  name="nom" value="<?php echo $listEnsUpdate['nom'] ?>">
                                </div>
                            </div>
                            <div class="row">
                            <div class="col-4 ">
                                    <label for="tel">Telephone</label>
                                    <input type="tel"  class="form-control" pattern="[0-9]{9}" maxlength="9" name="tel" value="<?php echo $listEnsUpdate['telephone'] ?>">
                                </div>
                                <div class="col-4 ">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?php echo $listEnsUpdate['mail'] ?>">
                                </div>
                                <div class="col-4 ">
                                <label for="types">Type</label><br>
                                <select class="form-control"  name="types" id="types">
                                    <option value="titulaire">Titulaire</option>
                                    <option value="missionnaire">Missonnaire</option>
                                    <option value="contractuel">Contractuel</option>
                                    <option selected value="<?php echo $listEnsUpdate['types'] ?>"> <?php echo $listEnsUpdate['types'] ?> </option>

                                </select>
                                </div>
                                <div class="row">
                                    <div class="col-4">
                                        <input class="btn mt-3 btn-lg bg-info btn-button text-white fw-bold "  type="submit" name="ajouter" value="Valider">
                                    </div>
                                </div>
                            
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
