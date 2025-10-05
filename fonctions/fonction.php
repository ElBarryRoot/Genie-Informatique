<?php 
require_once '../config/BDD.php';
// function InsertEtudiant($matricule,$prenom,$nom,$genre,$adresse,$niveau,$promotion,$annee){
//     $sql = ('INSERT INTO etudiants(matricule, prenom, nom, genre, adresse, niveau, id_promotion,annee_universitaire) VALUES(:matricule,:prenom,:nom,:genre,:adresse,:niveau,:id_promotion,:annee_universitaire)');
//     $tmp=bdd()->prepare($sql); 
//     $tmp->bindParam(':matricule',$matricule);
//     $tmp->bindParam(':prenom',$prenom);
//     $tmp->bindParam(':nom',$nom); 
//     $tmp->bindParam(':genre',$genre);
//     $tmp->bindParam(':adresse',$adresse);
//     $tmp->bindParam(':niveau',$niveau);
//     $tmp->bindParam(':id_promotion',$promotion);
//     $tmp->bindParam(':annee_universitaire',$annee);
//     return  $tmp->execute();
// }

function InsertEtudiant($matricule,$prenom,$nom,$genre,$adresse,$niveau,$promotion,$annee){
    $sql = ('INSERT INTO etudiants(matricule, prenom, nom, genre, adresse, niveau, id_promotion,annee_universitaire) VALUES(:matricule,:prenom,:nom,:genre,:adresse,:niveau,:id_promotion,:annee_universitaire)');
    $tmp=bdd()->prepare($sql); 
    $tmp->bindParam(':matricule',$matricule);
    $tmp->bindParam(':prenom',$prenom);
    $tmp->bindParam(':nom',$nom); 
    $tmp->bindParam(':genre',$genre);
    $tmp->bindParam(':adresse',$adresse);
    $tmp->bindParam(':niveau',$niveau);
    $tmp->bindParam(':id_promotion',$promotion);
    $tmp->bindParam(':annee_universitaire',$annee);
    return  $tmp->execute();
}
 


function verificationEtudiant($matricule) {
    $pdo=bdd();
    
    // Vérifier si l'étudiant a déjà une note pour cette matière
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiants WHERE matricule = :matricule");
    $stmt->execute(['matricule' => $matricule]);
    return $stmt->fetchColumn();
}

// fonction de verification
function verificationEnseignants($matricule) {
    $pdo=bdd();
    
    // Vérifier si l'étudiant a déjà une note pour cette matière
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM enseignants WHERE matricule = :matricule");
    $stmt->execute(['matricule' => $matricule]);
    return $stmt->fetchColumn();
}


function listEtudiants()
{
    $sql='SELECT id, matricule, prenom,nom,genre,adresse,niveau,nom_pro FROM etudiants INNER JOIN promotions ON etudiants.id_promotion=promotions.id_p';
    $tmp=bdd()->prepare($sql);
    $tmp->execute();
    return  $tmp->fetchAll();
}
// fonction pour verifier que etudiant existe
function etudiantexist($matricule)
{
    $sql='SELECT  * from etudiants Where matricule=:matricule';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':matricule',$matricule);
    $tmp->execute();
    return $tmp->rowcount();
}

// fonction pour verifier si un enseignants existe
function Enseignantexist($matricule)
{
    $sql='SELECT  * from enseignants Where matricule=:matricule';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':matricule',$matricule);
    $tmp->execute();
    return $tmp->rowcount();
   
}
function update_Etudiant($matricule,$prenom,$nom,$genre,$adresse,$niveau,$promotion,$id)
{
    
    $sql='UPDATE  etudiants SET matricule=:matricule,prenom=:prenom,nom=:nom,genre=:genre,adresse=:adresse,niveau=:niveau,id_promotion=:id_promotion where id=:id ';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':matricule',$matricule);
    $tmp->bindParam(':prenom',$prenom);
    $tmp->bindParam(':nom',$nom);
    $tmp->bindParam(':genre',$genre);
    $tmp->bindParam(':adresse',$adresse);
    $tmp->bindParam(':niveau',$niveau);
    $tmp->bindParam(':id_promotion',$promotion);
    $tmp->bindParam(':id',$id);
    return  $tmp->execute();
}

function listEtudiantupdate($id)
{
    $sql='SELECT *FROM etudiants where id=:id';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$id);
    $tmp->execute();
    return  $tmp->fetch();
}
function listEtudiantuPro($promotion)
{
    $sql='SELECT * FROM etudiants  where id_promotion=:id';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$promotion);
    $tmp->execute();
    return  $tmp->fetchAll();
}

function ajoutPromotion($libelle){
    $sql=('INSERT INTO promotions(nom_pro) VALUES (:nom_pro)');
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':nom_pro',$libelle);
    return  $tmp->execute();
}

// function verifictionPromotion($libelle){
    
//     $pdo = bdd();
//     $affiche = $pdo->prepare("SELECT COUNT(*) FROM promotions WHERE libelle=:libelle");
//     $affiche->bindParam(':libelle',$libelle) ;
//     $affiche->execute();
//     $COUNT=$affiche->fetchColumn();

// }

function listePromotion(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT*FROM promotions");
    $affiche->execute();
    return $affiche->fetchall();

}

function listemploiSem($semestre)
{
    $sql='SELECT * FROM emploi INNER JOIN promotions on emploi.id_pro=promotions.id_p INNER JOIN semestres ON emploi.id_semestre=semestres.id_se INNER JOIN matiere ON emploi.matiere=matiere.id_matiere where emploi.id_semestre=:id';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$semestre);
    $tmp->execute();
    return  $tmp->fetchAll();
}

function listeEmploi(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT id, promotions.nom_pro, semestres.libelle, matiere.nom_mat, jour, heure, salle FROM emploi INNER JOIN promotions ON emploi.id_pro=promotions.id_p INNER JOIN semestres ON  emploi.id_semestre=semestres.id_se  INNER JOIN matiere ON emploi.matiere=matiere.id_matiere");
    $affiche->execute();
    return $affiche->fetchall();

}


function update_Emploi($promotion,$semestre,$jour,$heure,$salle,$matiere,$id)
{
    echo 'fonction appeller ';
    $sql='UPDATE  emploi SET id_pro=:id_pro,id_semestre=:id_semestre,jour=:jour,heure=:heure,salle=:salle,matiere=:matiere where id=:id ';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id_pro',$promotion);
    $tmp->bindParam(':id_semestre',$semestre);
    $tmp->bindParam(':jour',$jour);
    $tmp->bindParam(':heure',$heure);
    $tmp->bindParam(':salle',$salle);
    $tmp->bindParam(':matiere',$matiere);
    $tmp->bindParam(':id',$id);
    $tmp->execute();

}

function listEmploiupdate($id)
{
    $sql='SELECT *FROM emploi INNER JOIN promotions ON emploi.id_pro=promotions.id_p INNER JOIN semestres ON emploi.id_semestre=semestres.id_se INNER JOIN matiere ON emploi.matiere=matiere.id_matiere where id=:id';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$id);
    $tmp->execute();
    return  $tmp->fetch();
}

function listeSemestre(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT*FROM semestres");
    $affiche->execute();
    return $affiche->fetchall();

}


function InsertEnseignant($matricule,$prenom,$nom,$telephone,$mail,$types){
    $sql = ('INSERT INTO enseignants(matricule, prenom, nom, telephone, mail, types ) VALUES(:matricule,:prenom,:nom,:telephone,:mail,:types)');
    $tmp=bdd()->prepare($sql); 
    $tmp->bindParam(':matricule',$matricule);
    $tmp->bindParam(':prenom',$prenom);
    $tmp->bindParam(':nom',$nom); 
    $tmp->bindParam(':telephone',$telephone);
    $tmp->bindParam(':mail',$mail);
    $tmp->bindParam(':types',$types);
    return  $tmp->execute();
}

function update_Enseignant($matricule,$prenom,$nom,$telephone,$mail,$types,$id)
{
    
 
    $sql='UPDATE  enseignants SET matricule=:matricule,prenom=:prenom,nom=:nom,telephone=:telephone,mail=:mail,types=:types where id=:id ';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':matricule',$matricule);
    $tmp->bindParam(':prenom',$prenom);
    $tmp->bindParam(':nom',$nom);
    $tmp->bindParam(':telephone',$telephone);
    $tmp->bindParam(':mail',$mail);
    $tmp->bindParam(':types',$types);
    $tmp->bindParam(':id',$id);
    return  $tmp->execute();
}

// function listEnseignantupdate($id)
// {
//     $sql='SELECT *FROM enseignants where id=:id';
//     $tmp=bdd()->prepare($sql);
//     $tmp->bindParam(':id',$id);
//     $tmp->execute();
//     return  $tmp->fetch();
// }

function InsertEmploi($promotion,$semestres,$jour,$heure,$salle,$matiere){
    $sql = ('INSERT INTO emploi(id_pro, id_semestre, jour, heure, salle,matiere ) VALUES(:id_pro,:id_semestre,:jour,:heure,:salle,:matiere)');
    $tmp=bdd()->prepare($sql); 
    $tmp->bindParam(':id_pro',$promotion);
    $tmp->bindParam(':id_semestre',$semestres);
    $tmp->bindParam(':jour',$jour); 
    $tmp->bindParam(':heure',$heure);
    $tmp->bindParam(':salle',$salle);
    $tmp->bindParam(':matiere',$matiere);
    return  $tmp->execute();
}



function listeEnseignant(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT id, matricule, prenom, nom, telephone, mail, types FROM enseignants");
    $affiche->execute();
    return $affiche->fetchall();

}

function ajoutMatiere($enseignant,$libelle,$semestres){
  
    $sql = ('INSERT INTO matiere(id_enseignant, nom_mat, id_semestre ) VALUES(:id_enseignant,:nom_mat,:id_semestre)');
    $tmp=bdd()->prepare($sql); 
    $tmp->bindParam(':id_enseignant',$enseignant);
    $tmp->bindParam(':nom_mat',$libelle);
    $tmp->bindParam(':id_semestre',$semestres);
    return  $tmp->execute(); 
}

function listeMatiere(){
    $pdo = bdd();
    $sql="Select id_matiere, nom_mat, nom, prenom, libelle FROM matiere INNER JOIN enseignants ON matiere.id_enseignant = enseignants.id INNER JOIN semestres ON matiere.id_semestre = semestres.id_se";
    $affiche=$pdo->prepare($sql);
    $affiche->execute();
    return $affiche->fetchAll();

}


function listmatiereSem($semestre)
{
    $sql='SELECT * FROM matiere INNER JOIN enseignants on matiere.id_enseignant=enseignants.id INNER JOIN semestres ON matiere.id_semestre=semestres.id_se where id_semestre=:id';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$semestre);
    $tmp->execute();
    return  $tmp->fetchAll();
}

function update_matiere($enseignant,$matiere,$semestre,$id)
{
    
    $sql='UPDATE  matiere SET id_enseignant=:id_enseignant,nom_mat=:nom_mat,id_semestre=:id_semestre where id_matiere=:id_matiere ';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id_enseignant',$enseignant);
    $tmp->bindParam(':nom_mat',$matiere);
    $tmp->bindParam(':id_semestre',$semestre);
    $tmp->bindParam(':id_matiere',$id);
    return  $tmp->execute();
}


function matiereUpdate($id)
{
    $sql='SELECT * FROM matiere INNER JOIN enseignants on id_enseignant=id INNER JOIN semestres on id_semestre=id_se where id_matiere=:id_matiere';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id_matiere',$id);
    $tmp->execute();
    return  $tmp->fetch();
}



function insernote($matiere,$note1,$note2,$note3,$moyenne,$observation,$matricule){
    $sql=('INSERT INTO notes(id_matiere,note1,note2,note3,moyenne,observation,matriculefk) VALUES(:id_matiere,:note1,:note2,:note3,:moyenne,:observation,:matriculefk)');
    $tmp = bdd()->prepare($sql) ;
    $tmp->bindParam(':id_matiere',$matiere);
    $tmp->bindParam(':note1',$note1);
    $tmp->bindParam(':note2',$note2);
    $tmp->bindParam(':note3',$note3);
    $tmp->bindParam(':moyenne',$moyenne);
    $tmp->bindParam(':observation',$observation);
    $tmp->bindParam(':matriculefk',$matricule);
    return $tmp->execute();
}


function listeNote(){
    $sql=('SELECT notes.id,matricule,prenom,nom,notes.id_matiere,notes.matriculefk,nom_mat,note1,note2,note3,moyenne,observation
    FROM notes LEFT JOIN etudiants 
    ON etudiants.matricule=notes.matriculefk 
     RIGHT JOIN matiere ON notes.id_matiere=matiere.id_matiere');
    $tmp=bdd()->prepare($sql);
    $tmp->execute();
    return $tmp->fetchAll();
}


function verificationnotes($matricule, $matiere) {
    $pdo=bdd();
    
    // Vérifier si l'étudiant a déjà une note pour cette matière
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE matriculefk = :matriculefk AND id_matiere = :id_matiere");
    $stmt->execute(['matriculefk' => $matricule, 'id_matiere' => $matiere]);
    return $stmt->fetchColumn();
}

function listNoteUpdate($id)
{
    $sql=('SELECT notes.id,matricule,matiere.id_matiere,prenom,nom,notes.id_matiere,notes.matriculefk,nom_mat,note1,note2,note3,moyenne,observation
    FROM notes LEFT JOIN etudiants 
    ON etudiants.matricule=notes.matriculefk 
     RIGHT JOIN matiere ON notes.id_matiere=matiere.id_matiere WHERE notes.id=:id' );
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$id);
    $tmp->execute();
    return  $tmp->fetch();
}

//modification note

function note_Update($matiere,$note1,$note2,$note3,$moyenne,$observation,$matricule,$id){
    $sql=('UPDATE notes SET id_matiere=:id_matiere,note1=:note1,note2=:note2,note3=:note3,moyenne=:moyenne,observation=:observation,matriculefk=:matriculefk WHERE id=:id');
    if (!is_numeric($matiere)) {
        throw new Exception("La valeur de 'id_matiere' doit forcement être un entier.");
    }
    $tmp = bdd()->prepare($sql) ;
    $tmp->bindParam(':id_matiere',$matiere);
    $tmp->bindParam(':note1',$note1);
    $tmp->bindParam(':note2',$note2);
    $tmp->bindParam(':note3',$note3);
    $tmp->bindParam(':moyenne',$moyenne);
    $tmp->bindParam(':observation',$observation);
    $tmp->bindParam(':matriculefk',$matricule);
    $tmp->bindParam(':id',$id);
    return $tmp->execute();
    
}
//listes note par matiere

function listnoteMatiere($matiere)
{
    $sql='SELECT * FROM notes INNER JOIN etudiants on notes.matriculefk=etudiants.matricule INNER JOIN matiere ON notes.id_matiere=matiere.id_matiere where notes.id_matiere=:id';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':id',$matiere);
    $tmp->execute();
    return  $tmp->fetchAll();
}


//Comptage des elements dans le dashboard
function nmbrEnsTitulaire(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id) as Nombre FROM enseignants WHERE types='titulaire'" );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}

function nmbrEnsContractuel(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id) as Nombre FROM enseignants WHERE types='contractuel'" );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}

function nmbrEnsMissionnnaire(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id) as Nombre FROM enseignants WHERE types='missionnaire'" );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}

function nmbrMatiere(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id_matiere) as Nombre FROM matiere" );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}


function nmbrEtudiantFille(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id) as Nombre FROM etudiants WHERE genre='Feminin'" );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}


function nmbrEtudiantGarcon(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id) as Nombre FROM etudiants WHERE genre='Masculin'" );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}

function nmbrEtudiantTotal(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id) as Nombre FROM etudiants " );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
}

function nmbrPromotion(){
    $pdo=bdd();
    $nombre=$pdo->prepare("SELECT COUNT(id_p) as Nombre FROM promotions " );
    $nombre-> execute();
    $reponse=$nombre ->fetch();
    return $reponse["Nombre"];
} 

// liste des garcons
function listEtudiant_garcon()
{
    $sql=("SELECT id, matricule, prenom,nom,genre,adresse,niveau,nom_pro FROM etudiants INNER JOIN promotions ON etudiants.id_promotion=promotions.id_p WHERE genre='Masculin'") ;
    $tmp=bdd()->prepare($sql);
    $tmp->execute();
    return  $tmp->fetchAll();
}

function listEtudiant_filles()
{
    $sql=("SELECT id, matricule, prenom,nom,genre,adresse,niveau,nom_pro FROM etudiants INNER JOIN promotions ON etudiants.id_promotion=promotions.id_p WHERE genre='Feminin'") ;
    $tmp=bdd()->prepare($sql);
    $tmp->execute();
    return  $tmp->fetchAll();
}

function liste_Promotion() 
{
    $sql=("SELECT id_p, nom_pro FROM promotions");
    $tmp=bdd()->prepare($sql);
    $tmp->execute();
    return $tmp->fetchAll();
}

function listeEnseignant_titulaires(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT id, matricule, prenom, nom, telephone, mail, types FROM enseignants WHERE types='titulaire'");
    $affiche->execute();
    return $affiche->fetchall();
}

function listeEnseignant_missionaires(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT id, matricule, prenom, nom, telephone, mail, types FROM enseignants WHERE types='missionnaire'");
    $affiche->execute();
    return $affiche->fetchall();
}

function listeEnseignant_contractuels(){
    $pdo = bdd();
    $affiche = $pdo->prepare("SELECT id, matricule, prenom, nom, telephone, mail, types FROM enseignants WHERE types='contractuel'");
    $affiche->execute();
    return $affiche->fetchall();
}

function Users(){
    $pdo = bdd();
    $sql=("SELECT matricule, mail FROM users WHERE mot_de_passe=:mot_de_passe");

}

// CONNEXION
function connexion($matricule,$motdpasse)
{
    $sql='SELECT *FROM users where matricule=:matricule and motdpasse=:motdpasse';
    $tmp=bdd()->prepare($sql);
    $tmp->bindParam(':matricule',$matricule);
    $tmp->bindParam(':motdpasse',$motdpasse);
    $tmp->execute();
    return  $tmp->rowCount();
}
//Ajouter un un user
// function Insertuser($matricule, $motdpasse, $droits){
//     $sql = ('INSERT INTO users(matricule, motdpasse, droits) VALUES(:matricule, :motdpasse, :droits)');
//     $tmp=bdd()->prepare($sql); 
//     $tmp->bindParam(':matricule',$matricule);
//     $tmp->bindParam(':mptdpass',$motdpasse);
//     $tmp->bindParam(':droits',$droits);
//     return  $tmp->execute();
// }
function InsertUser($matricule, $motdpasse, $droits) {
    $sql = "INSERT INTO users (matricule, motdpasse, droits) VALUES (:matricule, :motdpasse, :droits)";
    $tmp = $bdd->prepare($sql);
    return $tmp->execute([
        ':matricule' => $matricule,
        ':motdpasse' => $motdpasse,
        ':droits' => $droits
    ]);
}
?>
