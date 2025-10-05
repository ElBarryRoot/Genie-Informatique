<?php
 require_once'../fonctions/fonction.php';
 $matieres=listeMatiere();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <script>
        src="assets/js/bootstrap.min.js"
    </script>
    <title>affiche | matier</title>
</head>
<body>

<style>
    body{
        background: url("../images/2.jpg");
    }
</style>
    
<div class="container-fluid p-5 table-container">
        <div class="row">
            <div class="col-10 offset-1 table-responsive bg-white">
                <div class="card">
                    <div class="card-head  text-center text-dark fw-bold taille">
                        <div class="row">
                            <div class="col-1">
                                <a class="btn btn-primary btn-sm mt-2 fw-bold ms-3 mb-2" href="../Menu_admin/admin.php" >Home</a>
                                </div>
                                <div class="col-6 offset-2">
                                    Liste des matières
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body card-shadow">
                    <table  id="example1"  class="table table-hover table-striped " style="width:100%">
                            <thead  class="bg-primary text-white">
                                <tr>
                                    <th>Numero</th>
                                    <th>libelle</th>
                                    <th>prof charger du cours</th>
                                    <th>semestre</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                    <tbody>
                       
                        <?php foreach($matieres as $key=>  $matiere):?>
                        <tr >
                            <td><?=$key+1 ?></td>
                            <td><?=$matiere['nom_mat'] ?></td>
                            <td><?=$matiere['nom'].' '.$matiere['prenom'] ?></td>
                            <td><?=$matiere['libelle'] ?></td>
                            
                            <td>
                                <a class="btn btn-primary btn-sm mt-2 fw-bold " href="update_matiere.php?id_matiere=<?=$matiere['id_matiere'] ?>">Modifier</a>
                            </td> 
                        </tr>
                        <?php  endforeach; ?>
                         

                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

                <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- JavaScript de DataTables -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example1').DataTable({
            
        });
    });
</script>

</body>
</html>