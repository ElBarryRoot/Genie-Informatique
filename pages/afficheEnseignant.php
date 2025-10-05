<?php
    require_once'../fonctions/fonction.php';
    $enseignants=listeEnseignant();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enseignants</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <script>
        src="assets/js/bootstrap.min.js"
    </script>
</head>

<style>
        .taille {
            font-size: 20px;
        }
        body{
            background: url("../images/2.jpg");
        }
    </style>
<body >
    <div class="container-fluid p-5 table-container">
        <div class="row ">
            <div class="col-10 offset-1 table-responsive bg-white">
                <div class="card ">
                    <div class="card-head  text-center text-dark fw-bold taille">
                        <div class="row">
                            <div class="col-1">
                                <a class="btn btn-primary btn-sm mt-2 fw-bold me-3 mb-2 ms-1" href="../Menu_admin/admin.php" >Home</a>
                                </div>
                                <div class="col-8">
                                    La liste des Enseignants
                                </div>
                                <div class="col-2 offset-1">
                                    <a class="btn btn-primary btn-sm mt-2 fw-bold " href="../imprimable/enseignant.php" >Imprimer</a>
                                    <!-- <a class="btn btn-primary btn-sm mt-2 fw-bold nav-item" href="imprimerPro.php" id="impripromo">Par promotion</a> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                    <table id="example1"  class="table table-hover table-striped" style="width:100%">
                            <thead  class="bg-primary  f text-white">
                                <tr>
                                    <th>Numero</th>
                                    <th>Matricule</th>
                                    <th>prenom</th>
                                    <th>Nom</th>
                                    <th>Telephone</th>
                                    <th>Mail</th>
                                    <th>Types</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                    <tbody>
                       
                        <?php foreach($enseignants as $key=>  $enseignant):?>
                        <tr >
                            <td><?=$key+1 ?></td>
                            <td><?=$enseignant['matricule'] ?></td>
                            <td><?=$enseignant['prenom'] ?></td>
                            <td><?=$enseignant['nom'] ?></td>
                            <td><?=$enseignant['telephone'] ?></td>
                            <td><?=$enseignant['mail'] ?></td>
                            <td><?=$enseignant['types'] ?></td>
                            <td>
                                <a class="btn btn-primary btn-sm mt-2 fw-bold " href="updateEnseignant.php?id=<?php echo $enseignant['id'] ;?>">Modifier</a>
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

