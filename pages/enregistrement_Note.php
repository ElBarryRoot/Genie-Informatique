<?php 

require_once '../fonctions/fonction.php';
extract($_POST);

$erreur='';
$succes='';

// try {
    if(isset($valider))
    {   if(!preg_match('/^[0-9]{10}$/', $matricule)){
            $erreur ='le matricule doit se composer de 10 chiffres!';
        
        }elseif(empty($matricule) || empty($prenom) || empty($nom) || empty($matiere) || empty($note1) || empty($note2) || empty($note3) || empty($moyenne) || empty($observation)) {
             $erreur = "Tous les champs sont obligatoires";
        }elseif(verificationnotes($matricule, $matiere)>0){
            $erreur = "Cet étudiant a dèjà été noté sur cette matière, si vous avez besoin de modification contacter l'administrateur système!";
        }
        
            else{
                insernote($matiere,$note1,$note2,$note3,$moyenne,$observation,$matricule);
                $succes="Enregistrement effectué avec succès";
            }  
    }
    
    // } catch (\Throwable $th) {
    //     $erreur="Erreur d'insertion!";
    // }


$listMatiere= listeMatiere();
// $etudiants= listEtudiantNote();
$etudiants= listEtudiants();
//$etudiantNomPrenom=listNomPrenom($_GET['matricule']);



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
            <div class="card-head text-center bg-primary text-white fw-bold p-2">
                Enregistrement des Notes
            </div>
            <div class="card-body">
               <form action="" method="post" class="form-group">
                <div class="row">
                    <div class="col-4">
                         <label for=" matricule">Matricule</label>
                         <input type="text" id="matricule" class="form-control" maxlength="10" name="matricule" onkeyup="chargerInformations()">
                               <!-- <select class="form-control" name="matricule" id="matricule" onchange="chargerInformations()" >
                                <?php foreach($etudiants as $list): ?>
                                    <option value="<?php echo $list['id'] ?> "  > <?= $list['matricule'] ?> </option>
                                <?php endforeach;  ?>
                            </select> -->
                    </div> 
                    <div class="col-4 ">
                        <label for="prenom">Prenom</label>
                        <input type="text" class="form-control" id="prenom" name="prenom" readonly> 
                        
                    </div>
                     <div class="col-4 ">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" id="nom"  name="nom" readonly> 
                    </div>
                </div>
                <div class="row">
                <div class="col-4 ">
                    <label for="matiere">Matière</label>
                            <select class="form-control" name="matiere" id="matiere" required >
                                <?php foreach($listMatiere as $list): ?>
                                    <option value="<?php echo $list['id_matiere'] ?> "> <?= $list['nom_mat'] ?> </option>
                                <?php endforeach;  ?>
                            </select>
                    </div>
                    <div class="col-4 ">
                        <label for="note1">Note 1</label>
                        <input type="number" class="form-control" id="note1" name="note1" min="0" max="10" oninput="calculerMoyenne()">
                    </div>
                    <div class="col-4 ">
                        <label for="note2">Note 2</label>
                        <input type="number" class="form-control" name="note2" id="note2" min="0" max="10" oninput="calculerMoyenne()">
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 ">
                        <label for="note3">Note 3</label>
                        <input type="number" class="form-control" id="note3" name="note3" min="0" max="10" oninput="calculerMoyenne()">
                    </div>
                    <div class="col-4 ">
                        <label for="moyenne">Moyenne</label>
                        <input type="number" class="form-control" id="moyenne" name="moyenne" min="0" max="10" readonly>
                    </div>
                    
                    <div class="col-4 ">
                        <label for="observation">Observation</label>
                        <input type="text" id="observation" class="form-control" name="observation" readonly>
                    </div>

                </div>
                <div class="row">
                    <div class="col-4 offset-8">
                        <button href="" class="btn mt-3 btn-lg bg-primary btn-button text-white ms-4" name="valider" type="submit"> Valider</button>
                        <!-- <input class="btn mt-3 btn-lg  btn-button text-white bg-primary fw-bold ms-4 "  type="submit" name="afficher" value="Afficher"> -->
                        <a class="btn mt-3 btn-lg  btn-button text-white bg-primary ms-3 " href="afficheNote.php"  >Afficher</a>
                    </div>
                </div>
               </form>
            </div>
        </div>
    </div>
  </div>
</div>


<script>
       function chargerInformations() {
    var matricule = document.getElementById('matricule').value;

    console.log("Matricule sélectionné : " + matricule);
    // Vérifie si le matricule n'est pas vide
    if (matricule.length > 0) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'charger_etudiant.php?matricule=' + matricule, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var etudiant = JSON.parse(xhr.responseText);
                console.log("Réponse de l'étudiant : ", etudiant);
                // Remplir les champs prénom et nom si l'étudiant existe
                if (etudiant && etudiant.prenom && etudiant.nom) {
                    document.getElementById('prenom').value = etudiant.prenom;
                    document.getElementById('nom').value = etudiant.nom;
                } else {
                    // Si l'étudiant n'existe pas, effacer les champs
                    document.getElementById('prenom').value = '';
                    document.getElementById('nom').value = '';
                }
            }
        };
        xhr.send();
    } else {
        // Si le matricule est vide, effacer les champs prénom et nom
        document.getElementById('prenom').value = '';
        document.getElementById('nom').value = '';
    }
}




// function chargerInformations() {
//     var idEtudiant = document.getElementById('matricule').value;  // ID de l'étudiant sélectionné
    
//     console.log("ID Etudiant sélectionné : " + idEtudiant);  // Vérification

//     if (idEtudiant.length > 0) {
//         var xhr = new XMLHttpRequest();
//         xhr.open('GET', 'charger_etudiant.php?id_etudiant=' + idEtudiant, true);
//         xhr.onreadystatechange = function() {
//             if (xhr.readyState == 4 && xhr.status == 200) {
//                 console.log(xhr.responseText);  // Affiche la réponse brute dans la console pour déboguer
//                  var etudiant = JSON.parse(xhr.responseText);

//                 console.log("Réponse de l'étudiant : ", etudiant);  // Affiche les données de l'étudiant
                
//                 if (etudiant && etudiant.prenom && etudiant.nom) {
//                     document.getElementById('prenom').value = etudiant.prenom;
//                     document.getElementById('nom').value = etudiant.nom;
//                 } else {
//                     document.getElementById('prenom').value = '';
//                     document.getElementById('nom').value = '';
//                 }
//             }
//         };
//         xhr.send();
//     } else {
//         document.getElementById('prenom').value = '';
//         document.getElementById('nom').value = '';
//     }
// }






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