<?php
require_once '../fonctions/fonction.php';
// Initialisation des variables
$etudiants = []; 
$matieres = []; 
$etudiantNotes = []; 
$semestre;
$promotion;
// Tableau pour stocker les notes de chaque étudiant
// Si une promotion et un semestre sont sélectionnés, on exécute les requêtes
if ($promotion && $semestre) {
// 1. Requête pour récupérer les étudiants de la promotion
$stmt_etudiants = $pdo->prepare("SELECT* FROM etudiants WHERE promotion = :promotion");
$stmt_etudiants->execute(['promotion',$promotion]);
$etudiants = $stmt_etudiants->fetchAll(PDO::FETCH_ASSOC);
// 2. Requête pour récupérer les matières du semestre
 
$stmt_matieres = $pdo-prepare("SELECT* FROM matieres WHERE semestre = :semestre");
$stmt_matieres->execute(['semestre',$semestre]);
$matieres = $stmt_matieres->fetchAll(PDO::FETCH_ASSOC);
 
// 3. Parcours des étudiants pour récupérer les notes 
foreach ($etudiants as $etudiant) {
$sommeNotes = 0;
$nbreMat = 0;
foreach ($matieres as $matiere) {
// 4. Requête pour récupérer la note de l'étudiant dans la matière
$stmt_notes = $pdo-prepare("SELECT* FROM notes WHERE id_etudiant = :id_etudiant AND id_matiere = :id_matiere");
$stmt_notes->execute('id_etudiant' , $etudiant['id'],'id_matiere', $matiere['id']);
$note = $stmt_notes->fetchAll(PDO::FETCH_ASSOC);
 
// 5. Si une note est trouvée, on l'ajoute à la somme et on incrémente le compteur 
if ($note) {
$noteSemestruelle =$note['note1'] + $note['note2'] + $note['note3'];
$noteSemestruelle /= 3; 
// Calcul de la note moyenne si on a 3 notes
// Ajouter la note dans le tableau des notes de l'étudiant
$etudiantNotes[$etudiant['id']]
[$matiere['id']] = $noteSemestruelle;
$sommeNotes += $noteSemestruelle;
$nbreMat++;
  }
}

// 6. Calcul de la moyenne semestrielle de l'étudiant 
if ($nbreMat > 0) {
$etudiantNotes[$etudiant['id']] ['moyenneSemestrielle'] = $sommeNotes /$nbreMat;
         }

     }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=l">
<title>Étudiants, Matiéres et Notes</title>
</head>
<body>
<h1>Filtrer les étudiants, matières et notes</hl>
<!-- Formulaire pour les filtres-->
 
<form method="GET">
<label for="promotion">Promotion :</label>
<select name="promotion" id="promotion">
 
<option value="">-- Toutes les promotions --</option>
	<?php for ($i = 16; $i =19; $i++):?>
<option value="<?= $i ?>"<?=$promotion==$i? 'selected':''?>>Promotion <?= $i ?></option>
<?php endfor;?> 
</select>
<label for="semester">Semestre :</label>
<select name="semester" id="semester">
<option value="">-- Tous les semestres --</option>
<?php for ($i == 1 ; $i <= 8; $i++): ?>
<option value="<?= $i ?>"<?= $semestre==$i ? 'selected':'' ?>>Semestre<?= $i ?></option>
<?php endfor; ?>
</select>
<button type="submit">Rechercher</ button>
</form>
<!-- Tableau des étudiants, matières et notes -->
<h2>Liste des étudiants et de leurs notes</h2>
<table border="l " style="margin-top:20px;">
<thead>
    <tr> 
        <th>Étudiant</th>
        <?php foreach ($matieres as $matiere):?>
        <th><?= htmlspecialchars($matiere['nom'])?></th>
        <?php endforeach;?>
        <th>Moyenne Semestrielle</th>
    </tr>
</thead>
<tbody>
    <?php foreach ($etudiants as $etudiant): ?>
    <tr>
        <td><?=htmlspecialchars($etudiant['matricule'])?><?=htmlspecialchars($etudiant['nom'])?> <?= htmlspecialchars($etudiant['prenom']) ?></td>
        <?php foreach ($matieres as $matiere): ?>
        <?php
            $matiere_id = $matiere['id'];
            // Afficher la note pour chaque matière, ou un message si aucune note 
            echo isset($etudiantNotes[$etudiant['id']] [$matiere_id]) ? $etudiantNotes[$etudiant['id']][$matiere_id] : 'Aucune note';
        ?>
    </td>
    <?php endforeach; ?>
    <td>
        <?php
            // Afficher la moyenne semestrielle, ou 'Non disponible' si pas calculée 
            echo isset($etudiantNotes[$etudiant['id']] ['moyenneSemestrielle']) ? number_format($etudiantNotes[$etudiant[ 'id']]['moyenneSemestrielle'], 2) : 'Non disponible';
        ?>
    </td>
    </tr>
    <?php endforeach;?>
    </tbody>
    </table>
</body>
</html>
