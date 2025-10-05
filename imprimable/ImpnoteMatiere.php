<?php
session_start();

//if(isset($_SESSION['username_promotion'])){ 
//$user=$_SESSION['username_promotion'];
include('db_connexion.php');
require_once'../fonctions/fonction.php';
// 
// print_r($_POST['']);
$data_etu=listnoteMatiere($_POST['matiere']);

if (isset( $_POST['valider'])) {
	if (!empty($_POST['matiere'])) {
		
	}
}
 

// print_r($data_etu);
// Etudiant

// $result_etu=$bd->query($query_etu);
// $data_etu=$result_etu->fetchAll();
// $result_etu->closeCursor();	
// FIN RECUPERATION		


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
		$this->Cell(60,8,'DEPARTEMENT: Genie Informatique',0,1,'C');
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
		$this->Cell(275,-23,'Email: astourep@gmail.com',0,1,'C');
		$this->Cell(470,22,'Tel: +224620728229',0,1,'C');
		$this->SetX(0);
		$this->SetY(43);
		$this->Cell(60,8,'BP: 63 Mamou',0,1,'C');
		$this->Cell(275,8,'Annee Universitaire: 2024-2025',0,1,'C');
		//$this->Cell(470,8,'Annee Universitaire: 2023-2024',0,1,'C');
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
$pdf->Cell(75,6,'les notes par matieres',0,1,'C');				
$pdf->Ln(10); // saut de ligne 10mm	



// Fonction en-tête des tableaux en 3 colonnes de largeurs variables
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
	$pdf->Cell(30,8,'matricule',1,0,'C',1);
	// position de la colonne 3 (55 = 25+30)
	$pdf->SetX(55); 
	$pdf->Cell(30,8,'prenom',1,0,'C',1);
	// position de la colonne 4 (85 = 55+30)
	$pdf->SetX(85); 
	$pdf->Cell(30,8,'nom',1,0,'C',1);
	// position de la colonne 5 (155 = 85+30)
	$pdf->SetX(115); 
	$pdf->Cell(30,8,'Matiere',1,0,'C',1);
	// position de la colonne 6 (145 = 115+30)
	$pdf->SetX(145); 
	$pdf->Cell(20,8,'note1',1,0,'C',1);
	// position de la colonne 7 (195 = 145+50)
	$pdf->SetX(165); 
	$pdf->Cell(20,8,'note2',1,0,'C',1);
	// position de la colonne 7 (195 = 145+50)
	$pdf->SetX(185); 
	$pdf->Cell(30,8,'note3',1,0,'C',1);
	// position de la colonne 7 (195 = 145+50)
	$pdf->SetX(215); 
	$pdf->Cell(30,8,'Moyenne',1,0,'C',1);
	// position de la colonne 7 (195 = 145+50)
	$pdf->SetX(245); 
	$pdf->Cell(30,8,'observation',1,0,'C',1);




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

for ($i=0;$i<count($data_etu);$i++){
	$id=$data_etu[$i] ["id"];
	$promotion=$data_etu[$i] ["matriculefk"];
	$nom_etu=$data_etu[$i] ["prenom"];
	$prenom_etu=$data_etu[$i] ["nom"];
	$genre_etu=$data_etu[$i] ["nom_mat"];
	$Adresse=$data_etu[$i] ["note1"];
	$note1=$data_etu[$i] ["note2"];
	$note2=$data_etu[$i] ["note3"];
	$not3=$data_etu[$i] ["moyenne"];
	$moy=$data_etu[$i] ["observation"];

	
	// $query_dep_l="SELECT nom_pro FROM promotions WHERE id_p='$promotion'";
	// $result_dep_l=$bd->query($query_dep_l);
	// $data_dep_l=$result_dep_l->fetchAll();
	// $result_dep_l->closeCursor(); 
	// $nom_dep_recup=$data_dep_l[0]["nom_pro"];
	// // recuperation des semestre
	// $query_dep_l="SELECT libelle FROM semestres WHERE id_se='$nom_etu'";
	// $result_dep_l=$bd->query($query_dep_l);
	// $data_dep_l=$result_dep_l->fetchAll();
	// $result_dep_l->closeCursor(); 
	// $nom_dep_recup=$data_dep_l[0]["libelle"];

	// // recuperation de la matiere
	// $query_dep_l="SELECT nom_mat FROM matiere WHERE id_matiere='$niveau'";
	// $result_dep_l=$bd->query($query_dep_l);
	// $data_dep_l=$result_dep_l->fetchAll();
	// $result_dep_l->closeCursor(); 
	// $nom_dep_recup=$data_dep_l[0]["nom_mat"];

	// position abcisse de la colonne 1 (10mm du bord)
	$pdf->SetY($position_detail);
	$pdf->SetX(10);
	$pdf->MultiCell(15,8,$i+1,1,'C');	// 60 >largeur colonne, 8 >hauteur colonne
	// position de la colonne 2 (25 = 10+15)
	$pdf->SetY($position_detail);
	$pdf->SetX(25); 
	$pdf->MultiCell(30,8,utf8_decode($promotion),1,'C');
	// position de la colonne 3 (85 = 25+60)
	$pdf->SetY($position_detail);
	$pdf->SetX(55); 
	$pdf->MultiCell(30,8,utf8_decode($nom_etu),1,'C');
	// position de la colonne 4 (115 = 85+30)
	$pdf->SetY($position_detail);
	$pdf->SetX(85); 
	$pdf->MultiCell(30,8,utf8_decode($prenom_etu),1,'C');
	// position de la colonne 5 (145 = 115+30)
	$pdf->SetY($position_detail);
	$pdf->SetX(115); 
	$pdf->MultiCell(30,8,$genre_etu,1,'C');
	// position de la colonne 5 (175 = 145+30)
	$pdf->SetY($position_detail);
	$pdf->SetX(145); 
	$pdf->MultiCell(20,8,$Adresse,1,'C');
	// position de la colonne 7 (225 = 175+50)
	$pdf->SetY($position_detail);
	$pdf->SetX(165); 
	$pdf->MultiCell(20,8,$note1,1,'C');
	// position de la colonne 8 (255 = 225+50)
	$pdf->SetY($position_detail);
	$pdf->SetX(185); 
	$pdf->MultiCell(30,8,utf8_decode($note2),1,'C');
	// position de la colonne 9 (255 = 225+50)
	$pdf->SetY($position_detail);
	$pdf->SetX(215); 
	$pdf->MultiCell(30,8,utf8_decode($note2),1,'C');
	// position de la colonne 10 (255 = 225+50)
	$pdf->SetY($position_detail);
	$pdf->SetX(245); 
	$pdf->MultiCell(30,8,utf8_decode($note2),1,'C');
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


$pdf->Output('etudiant.pdf','I'); // affichage à l'écran
// Ou export sur le serveur
// $pdf->Output('F', '../test.pdf');
?>
