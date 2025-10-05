<?php
session_start();

//if(isset($_SESSION['username_promotion'])){ 
//$user=$_SESSION['username_promotion'];
include('db_connexion.php');
// $username=$_SESSION['username_promotion'];

// $action="Impression liste des matieres par ".$username." ".date("Y-m-d_H-i-s"); 
// $query_his="insert into historique (nom_user,action) values('$username','$action')";
// $bd->exec($query_his);

// verifier si le semestre est passer en parametre
require_once'../fonctions/fonction.php';

// print_r($_POST);

if (isset( $_POST['valider'])) {
	if (!empty($_POST['semestre'])) {
		
	}
}

$data_etu=listmatiereSem($_POST['semestre']);
// Etudiant
// // $semestres = 'semestre 1';
// $query="SELECT * FROM emploi ";
// $result=$bd->query($query);
// $data=$result->fetchAll();
// $result->closeCursor();	
// // FIN RECUPERATION		


//}else{
//echo '<script>document.location.replace("index.php");</script>';	
//}

// Appel de la librairie FPDF
require("fpdf/fpdf.php");


// Création de la class PDF
class PDF extends FPDF {
	// Header
	function Header() {
		// Logo : 8 >position à gauche du document (en mm), 2 >position en haut du document, 80 >largeur de l'image en mm). La hauteur est calculée automatiquement.
		$this->Image('p16.PNG',120,8);
		//$this->Image('logo_agence.png',8,2);
		// Titre gras (B) police Helbetica de 11
		$this->SetFont('Helvetica','B',11);
		// fond de couleur gris (valeurs en RGB)
		$this->setFillColor(230,230,230);
		$this->Cell(60,8,'INSTITUT SUPERIEUR',0,1,'C');
		$this->SetY(15);
		$this->Cell(60,8,'DE TECHNOLOGIE DE MAMOU',0,1,'C');
		$this->SetY(19);
		$this->Cell(60,8,'------------------------------',0,1,'C');
		$this->Ln(5);
		$this->Cell(60,8,'SERVICE: DU DEPARTEMENT',0,1,'C');
		// Titre gras (B) police Helbetica de 11
		$this->SetFont('Helvetica','B',11);
		// fond de couleur gris (valeurs en RGB)
		$this->setFillColor(230,230,230);
		$this->SetX(70);
		$this->SetY(10);
		$this->Cell(470,8,'REPUBLIQUE DE GUINEE',0,1,'C');
		$this->SetY(14);
		$this->SetFont('Helvetica','',9);
		$this->Cell(470,8,'Travail-Justice-Solidarite',0,1,'C');
		$this->SetY(17);
		$this->Cell(470,8,'------------------------------',0,1,'C');
		$this->Ln(2);
		$this->SetFont('Helvetica','',11);
		$this->Cell(470,8,'Ministere de l\'Enseignement Superieur de la',0,1,'C');
		$this->SetY(31);
		$this->Cell(470,8,'Recherche Scientifique et de l\'Inovation',0,1,'C');
		$this->SetY(35);
		$this->Cell(470,8,'(M.E.S.R.S.I)',0,1,'C');
		// Saut de ligne 20 mm
		$this->Ln();
		$this->Cell(60,8,'N.Ref:....../ISTM/SC/23',0,1,'C');
		$this->Cell(275,-23,'Email: mariamadiane0101@gmail.com',0,1,'C');
		$this->Cell(470,22,'Tel: +224628620724',0,1,'C');
		$this->SetX(0);
		$this->SetY(43);
		$this->Cell(60,8,'BP: 63 Mamou',0,1,'C');
		$this->Cell(275,8,date('Y-m-d').' A Mamou ',0,1,'C');
		//$this->Cell(470,8,'Annee Universitaire: 2023-2024',0,1,'C');
		$this->Cell(470,-31,date('Y-m-d').' A Mamou ',0,1,'C');
		$this->SetY(45);
		$this->Cell(280,8,'_________________________________________________________________________________________________________________________________',0,1,'C');
		//$this->Cell(0,8,function_line(),0,1,'C');
		// Titre gras (B) police Helbetica de 11
		$this->SetFont('Helvetica','B',11);
		// fond de couleur gris (valeurs en RGB)
		$this->setFillColor(230,230,230);
 		// position du coin supérieur gauche par rapport à la marge gauche (mm)
		$this->SetX(70);
		// Texte : 60 >largeur ligne, 8 >hauteur ligne. Premier 0 >pas de bordure, 1 >retour à la ligneensuite, C >centrer texte, 1> couleur de fond ok	
		$this->Cell(60,8,'',0,1,'C',0);
		// Saut de ligne 10 mm
		$this->Ln(10);		
	}
	// Footer
	function Footer() {
		// Positionnement à 1,5 cm du bas
		$this->SetY(-15);
		// Police Arial italique 8
		$this->SetFont('Helvetica','I',9);
		// Numéro de page, centré (C)
		$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
	}
}


// On active la classe une fois pour toutes les pages suivantes
// Format portrait (>P) ou paysage (>L), en mm (ou en points > pts), A4 (ou A5, etc.)
$pdf = new PDF('L','mm','A4');

// Nouvelle page A4 (incluant ici logo, titre et pied de page)
$pdf->AddPage();
// Polices par défaut : Helvetica taille 9
$pdf->SetFont('Helvetica','B',9);
// Couleur par défaut : noir
$pdf->SetTextColor(0);
// Compteur de pages {nb}
$pdf->AliasNbPages();
// Sous-titre calées à gauche, texte gras (Bold), police de caractère 11
$pdf->SetFont('Helvetica','B',11);
$pdf->Cell(470,-31,date('Y-m-d').' A Mamou ',0,1,'C');

// Sous-titre calées à gauche, texte gras (Bold), police de caractère 11
$pdf->SetFont('Helvetica','B',11);
// couleur de fond de la cellule : gris clair
$pdf->setFillColor(230,230,230);
//
$pdf->setY(70);
$pdf->setX(110);
// Cellule avec les données du sous-titre sur 2 lignes, pas de bordure mais couleur de fond grise
$pdf->Cell(75,6,'LISTE DES MATIERES PAR SEMESTRE',0,1,'C');				
$pdf->Ln(10); // saut de ligne 10mm	



// Fonction en-tête des tableaux en 7 colonnes de largeurs variables
function entete_table($position_entete) {
	global $pdf;
	$pdf->SetDrawColor(183); // Couleur du fond RVB
	$pdf->SetFillColor(221); // Couleur des filets RVB
	$pdf->SetTextColor(0); // Couleur du texte noir
	$pdf->SetY($position_entete);
	// position de colonne 1 (10mm à gauche)	
	$pdf->SetX(10);
	$pdf->Cell(15,8,'N.',1,0,'C',1);	// 60 >largeur colonne, 8 >hauteur colonne
	// position de la colonne 2 (25 = 10+15)
	$pdf->SetX(25); 
	$pdf->Cell(50,8,'Matière',1,0,'C',1);
	// position de la colonne 3 (75 = 25+50)
	$pdf->SetX(75); 
	$pdf->Cell(60,8,'Prof chargé du cours',1,0,'C',1);
	// position de la colonne 4 (135 = 75+60)
	$pdf->SetX(135); 
	$pdf->Cell(30,8,'Semestre',1,0,'C',1);
	// // position de la colonne 5 (195 = 135+60)
	// $pdf->SetX(195); 
	// $pdf->Cell(30,8,'Heure',1,0,'C',1);
	// // position de la colonne 6 (225 = 195+30)
	// $pdf->SetX(225); 
	// $pdf->Cell(30,8,'Salle',1,0,'C',1);
	// // position de la colonne 7 (255 = 135+60)
	// $pdf->SetX(255); 
	// $pdf->Cell(30,8,'Matiere',1,0,'C',1);


	$pdf->Ln(); // Retour à la ligne
}
// AFFICHAGE EN-TÊTE DU TABLEAU
// Position ordonnée de l'entête en valeur absolue par rapport au sommet de la page (60 mm)
$position_entete = 90;
// police des caractères
$pdf->SetFont('Helvetica','',9);
$pdf->SetTextColor(0);
// on affiche les en-têtes du tableau
entete_table($position_entete);


$position_detail = 98; // Position ordonnée = $position_entete+hauteur de la cellule d'en-tête (90+8)

for ($i=0;$i<count($data);$i++){
	$id=$data[$i] ["id_matiere"];
	$nom=$data[$i] ["nom_mat"];
	$matier=$data[$i] ['nom'].' '.$matiere['prenom'];
	$semestre=$data[$i] ["id_semestre"];

	//recupérer promotion
	$query_dep_l="SELECT nom,prenom FROM enseignants WHERE id='$ense'";
	$result_dep_l=$bd->query($query_dep_l);
	$data_dep_l=$result_dep_l->fetch();
	$result_dep_l->closeCursor();
	$nom_dep_recup=$data_dep_l;
	//recupérer semestre
	$query_ens="SELECT libelle FROM semestres WHERE id_se='$semestre'";
	$result_ens=$bd->query($query_ens);
	$data_ens=$result_ens->fetchAll();
	$result_ens->closeCursor();
	$nom_d=$data_dep_l[0]["libelle"];
	// position abcisse de la colonne 1 (10mm du bord)
	$pdf->SetY($position_detail);
	$pdf->SetX(10);
	$pdf->MultiCell(15,8,$i+1,1,'C');	// 60 >largeur colonne, 8 >hauteur colonne
	// position de la colonne 2 (25 = 10+15)
	$pdf->SetY($position_detail);
	$pdf->SetX(25); 
	$pdf->MultiCell(50,8,utf8_decode($nom),1,'C');
	// position de la colonne 3 (85 = 25+60)
	$pdf->SetY($position_detail);
	$pdf->SetX(75); 
	$pdf->MultiCell(60,8,utf8_decode($matier['id_enseignant']),1,'C');
	// position de la colonne 4 (115 = 85+30)
	$pdf->SetY($position_detail);
	$pdf->SetX(135); 
	$pdf->MultiCell(60,8,utf8_decode($semestre['id_semestre']),1,'C');
	// // position de la colonne 5 (195= 135+60)
	// $pdf->SetY($position_detail);
	// $pdf->SetX(195); 
	// $pdf->MultiCell(30,8,utf8_decode($heure['heure']),1,'C');
	// // position de la colonne 6 (225 = 195+30)
	// $pdf->SetY($position_detail);
	// $pdf->SetX(225); 
	// $pdf->MultiCell(30,8,utf8_decode($jour['salle']),1,'C');
	// // position de la colonne 7 (255 = 225+30)
	// $pdf->SetY($position_detail);
	// $pdf->SetX(255); 
	// $pdf->MultiCell(30,8,utf8_decode($matiere['matiere']),1,'C');
	

	// on incrémente la position ordonnée de la ligne suivante (+8mm = hauteur des cellules)	
	$position_detail += 8; 
}


/*/ Nouvelle page PDF
$pdf->AddPage();
// Polices par défaut : Helvetica taille 9
$pdf->SetFont('Helvetica','',11);
// Couleur par défaut : noir
$pdf->SetTextColor(0);
// Compteur de pages {nb}
$pdf->AliasNbPages();
$pdf->Cell(500,20,utf8_decode('Plus rien à vous dire ;-)'));*/


$pdf->Output('matiere.pdf','I'); // affichage à l'écran
// Ou export sur le serveur
// $pdf->Output('F', '../test.pdf');
?>
