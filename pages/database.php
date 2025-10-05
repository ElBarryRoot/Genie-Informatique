<?php

        $baseHost="localhost" ;
        $dbname="gestion_departement";
        $user="root";
        $passwrd="";
       

        function connection()
        {
            try
            {
                $connection= new PDO("mysql:host=".$baseHost.";dbname=".$dbname,$user,$passwrd);
                
            }
            catch(PDOException $e)
            {
                die($e->getMessage());
            }
            return $connection;
        }

        function deconnexion()
        {
            $connection = null;
        }
    
 
 ?>