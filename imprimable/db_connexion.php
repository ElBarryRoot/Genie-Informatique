<?php
//Connexion à la bd
try {
	$bd=new PDO('mysql:host=localhost;dbname=gestion_departement;charset=UTF8','root','');
}
catch (Exception $e){
	die('Erreur:'.$e->getMessage());
}
//Fin connexion--------------------------------------------------------------------------------------------

?>