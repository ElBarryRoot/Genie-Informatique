<?php
 require_once '../fonctions/fonction.php';
 $emplois=listeEmploi();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <title>affiche | Emploi</title>
</head>
<body>

<style>
    body{
        background: url("../images/2.jpg");
    }
</style>
    
<div class="container-fluid p-5 table-container">
        <div class="row">
            <div class="col-10 offset-1 table-responsive">
                <div class="card shadow">
                    <div class="card-head  text-center text-dark fw-bold taille">
                        <div class="row">
                            <div class="col-1">
                                <a class="btn btn-primary btn-sm mt-2 fw-bold ms-1 mb-1" href="../Menu_admin/admin.php" >Home</a>
                                </div>
                                <div class="col-8">
                                    Les Emplois du temps
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body card-shadow">
                    <table class="table bg-white table-hover table-striped "  style="width:100%">
                            <thead  class="bg-primary text-white">
                                <tr>
                                    <th>Numero</th>
                                    <th>promotion</th>
                                    <th>semestre</th>
                                    <th>Jours</th>
                                    <th>Heure</th>
                                    <th>Salle</th>
                                    <th>Matière</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                    <tbody>
                       
                        <?php foreach($emplois as $key=>  $emploi):?>
                        <tr >
                            <td><?=$key+1 ?></td>
                            <td><?=$emploi['nom_pro'] ?></td>
                            <td><?=$emploi['libelle'] ?></td>
                            <td><?=$emploi['jour'] ?></td>
                            <td><?=$emploi['heure'] ?></td>
                            <td><?=$emploi['salle'] ?></td>
                            <td><?=$emploi['nom_mat'] ?></td>
                            <td>
                            <a class="btn btn-primary btn-sm mt-2 fw-bold " href="update_emploi.php?id=<?php echo $emploi['id'] ;?>">Modifier</a>
                            </td> 
                        </tr>
                        <?php  endforeach; ?>
                         

                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>