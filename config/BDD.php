<?php 
 function bdd()
 {
    try {
       $connec=new PDO('mysql:host=localhost;dbname=gestion_departement;charset=utf8','root','');
       $connec->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
       return $connec ;
    }catch (Throwable $th) {
        echo 'échec de connexion a la base de donnée: ' .$th->getMessage();
        exit;
    }
 }

?>