<?php 
require_once '../fonctions/fonction.php';
extract($_POST);
$Notes=listeNote();


?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <title>Notes | Liste notes</title>
</head>
<body>
<div class="container-fluid p-5 table-container">
        <div class="row">
            <div class="col-12 table-responsive">
        
                <div class="card shadow">
                    <div class="card-head  text-center text-dark fw-bold">
                      <div class="row">
                        <div class="col-1">
                            <a class="btn btn-primary btn-sm mt-2 fw-bold ms-3" href="../Menu_admin/admin.php" >Home</a>
                        </div>
                        <div class="col-10 text-center fw-bold">
                                La liste des Notes
                        </div>
                       
                      </div>
                    </div>
                    <div class="card-body">
                    <table class="table table-bordered table-hover table-striped  table-condensed">
                            <thead  class="bg-primary  f text-white">
                                <tr>
                                    <th>Numero</th>
                                    <th>Matricule</th>
                                    <th>Prenom</th>
                                    <th>Nom</th>
                                    <th>Matière</th>
                                    <th>Note 1</th>
                                    <th>Note 2</th>
                                    <th>Note 3</th>
                                    <th>Moyenne</th>
                                    <th>Observation</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach($Notes as $key=>  $list):?>
                                <tr >
                                    <td><?=$key+1 ?></td>
                                    <td><?=$list['matriculefk'] ?></td>
                                    <td><?=$list['prenom'] ?></td>
                                    <td><?=$list['nom'] ?></td>
                                    <td><?=$list['nom_mat'] ?></td>
                                    <td><?=$list['note1'] ?></td>
                                    <td><?=$list['note2'] ?></td>
                                    <td><?=$list['note3'] ?></td>
                                    <td><?=$list['moyenne'] ?></td>
                                    <td><?=$list['observation'] ?></td>
                                    <td>
                                    <a class="btn btn-primary btn-sm mt-2 fw-bold ms-3 "name="mod" href="noteUpdate.php?id=<?php echo $list['id'] ;?>"  >Modifier</a>

                                    </td>
                                </tr>
                                <?php  endforeach; ?>
                            </tbody>
                    </table>

                    </div>
                </div>

                
            </div>
        </div>
       
</div>
</body>
</html>