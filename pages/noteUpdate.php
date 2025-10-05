<?php
extract($_POST);
require_once '../fonctions/fonction.php';

$listNoteUpdate = listNoteUpdate($_GET['id']);
$erreur='';
$succes='';



// $prenom = isset($_GET['prenom']) ? $_GET['prenom'] : '';
// $nom = isset($_GET['nom']) ? $_GET['nom'] : '';
// $libelle = isset($_GET['libelle']) ? $_GET['libelle'] : '';

//try {
    if(isset($modifier))
    {   if(!preg_match('/^[0-9]{10}$/', $matricule)){
            $erreur ='le matricule doit se composer de 10 chiffres!';
        
        }elseif(empty($matricule) || empty($prenom) || empty($nom) || empty($matiere) || empty($note1) || empty($note2) || empty($note3) || empty($moyenne) || empty($observation)) {
             $erreur = "Tous les champs sont obligatoires";
        // }elseif(verificationnotes($matricule, $matiere)>0){
        //     $erreur = "Cet étudiant a dèjà été noté sur cette matière, si vous avez besoin de modification contacter l'administrateur système!";
        }
        
            else{
                note_Update($matiere,$note1,$note2,$note3,$moyenne,$observation,$matricule,$_GET['id']);
                $succes="Enregistrement effectué avec succès";
                header('location:afficheNote.php');
            }  
    }
    
    // // } catch (\Throwable $th) {
    // //     $erreur="Erreur d'insertion!";
    // }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <script src="../assets/js/bootstrap.js"></script>
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <title>Notes</title>
</head>
<body>
<div class="container-fluid  p-4">
  <div class="row mt-4">
    <div class="col-8 offset-2">
        <?php if($succes !=''){ ?>
        <div class="alert text-center alert-success text-white">
            <?php echo $succes ?>
        </div>
        <?php } ?>
        <div class="card shadow">
            <div class="card-head text-center bg-primary text-white fw-bold">
                Enregistrement des Notes
            </div>
            <div class="card-body">
               <form action="" method="POST" class="form-group">
                <div class="row">
                    <div class="col-4">
                         <label for=" matricule">Matricule</label>
                         <input type="text" id="matricule" class="form-control" maxlength="10" name="matricule" value="<?php echo $listNoteUpdate['matricule'] ?>">
                               <!-- <select class="form-control" name="matricule" id="matricule" onchange="chargerInformations()" >
                                <?php foreach($etudiants as $list): ?>
                                    <option value="<?php echo $list['id'] ?> "  > <?= $list['matricule'] ?> </option>
                                <?php endforeach;  ?>
                            </select> -->
                    </div> 
                    <div class="col-4 ">
                        <label for="prenom">Prenom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom"  value="<?php echo $listNoteUpdate['prenom'] ?>" readonly> 
                        
                    </div>
                     <div class="col-4 ">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" id="nom"  name="nom" value="<?php echo $listNoteUpdate['nom'] ?>" readonly> 
                    </div>
                </div>
                <div class="row">
                <div class="col-4 ">
                    <label for="matiere">Matière</label>
                     <input type="text"  class="form-control"  name="matiere" value="<?php echo $listNoteUpdate['id_matiere'] ?>">
                          
                           
                    </div>
                    <div class="col-4 ">
                        <label for="note1">Note 1</label>
                        <input type="number" class="form-control" id="note1" name="note1" value="<?php echo $listNoteUpdate['note1'] ?>" min="0" max="10" oninput="calculerMoyenne()">
                    </div>
                    <div class="col-4 ">
                        <label for="note2">Note 2</label>
                        <input type="number" class="form-control" name="note2" id="note2" value="<?php echo $listNoteUpdate['note2'] ?>" min="0" max="10" oninput="calculerMoyenne()">
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 ">
                        <label for="note3">Note 3</label>
                        <input type="number" class="form-control" id="note3" name="note3" value="<?php echo $listNoteUpdate['note3'] ?>" min="0" max="10" oninput="calculerMoyenne()">
                    </div>
                    <div class="col-4 ">
                        <label for="moyenne">Moyenne</label>
                        <input type="number" class="form-control" id="moyenne" name="moyenne" value="<?php echo $listNoteUpdate['moyenne'] ?>" min="0" max="10" readonly>
                    </div>
                    
                    <div class="col-4 ">
                        <label for="observation">Observation</label>
                        <input type="text" id="observation" class="form-control" name="observation" value="<?php echo $listNoteUpdate['observation'] ?>" readonly>
                    </div>

                </div>
                <div class="row">
                    <div class="col-4 offset-8">
                        <button href="" class="btn  mt-3 fw-bold text-white btn-lg bg-primary ms-4 " name="modifier" type="submit"> Modifier</button>
                       
                    </div>
                </div>
               </form>
            </div>
        </div>
    </div>
  </div>
</div>


<script>

        //Calcule de la moyenne 

        function calculerMoyenne() {
        var note1 = parseFloat(document.getElementById('note1').value) || 0;
        var note2 = parseFloat(document.getElementById('note2').value) || 0;
        var note3 = parseFloat(document.getElementById('note3').value) || 0;
        
        var moyenne = ((note1*0.3) + (note2*0.3) + (note3*0.4));
        document.getElementById('moyenne').value = moyenne.toFixed(2);

        attribuerObservation(moyenne);
        }

        // Ajouter l'événement de calcul de la moyenne sur les champs de notes
        document.getElementById('note1').addEventListener('input', calculerMoyenne);
        document.getElementById('note2').addEventListener('input', calculerMoyenne);
        document.getElementById('note3').addEventListener('input', calculerMoyenne);


        // Fonction pour attribuer une observation en fonction de la moyenne
        function attribuerObservation(moyenne) {
        var observation = (moyenne < 5) ? "Échec" : "Réussi";
        document.getElementById('observation').value = observation;  // Assurez-vous d'avoir un champ 'observation' dans votre HTML
        }

        // Ajouter l'événement de calcul de la moyenne sur les champs de notes
        document.getElementById('note1').addEventListener('input', calculerMoyenne);
        document.getElementById('note2').addEventListener('input', calculerMoyenne);
        document.getElementById('note3').addEventListener('input', calculerMoyenne);



        

</script>



</body>
</html>