<?php
require_once '../fonctions/fonction.php';
extract($_POST);

$etudiants= listEtudiants();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant | Inscription</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">

    <script>
        src="assets/js/bootstrap.min.js"
    </script>
    <style>
        .taille {
            font-size: 20px;
        }
        body{
            background: url("../images/2.jpg")
        }
    </style>
</head>
<body>



    <div class="container-fluid p-5 table-container">
        <div class="row">
            <div class="col-11 offset-1 table-responsive">
                <div class="card shadow">
                    <div class="card-head  text-center text-dark fw-bold taille">
                       <div class="row">
                            <div class="col-1">
                                <a class="btn btn-primary btn-sm mt-2 fw-bold ms-3" href="../Menu_admin/admin.php" >Home</a>
                            </div>
                            <div class="col-6 offset-2">
                                La liste des Etudiants
                            </div>
                            <div class="col-3 ">
                                <a class="btn btn-primary btn-sm mt-2 fw-bold " href="../imprimable/etudiant.php" >Imprimer</a>
                                <a class="btn btn-primary btn-sm mt-2 fw-bold nav-item" href="imprimerPro.php" id="impripromo">Par promotion</a>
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
                                    <th>Genre</th>
                                    <th>Adresse</th>
                                    <th>Niveau</th>
                                    <th>Promotion</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach($etudiants as $key=>  $etudiant):?>
                                <tr >
                                    <td><?=$key+1 ?></td>
                                    <td><?=$etudiant['matricule'] ?></td>
                                    <td><?=$etudiant['prenom'] ?></td>
                                    <td><?=$etudiant['nom'] ?></td>
                                    <td><?=$etudiant['genre'] ?></td>
                                    <td><?=$etudiant['adresse'] ?></td>
                                    <td><?=$etudiant['niveau'] ?></td>
                                    <td><?=$etudiant['nom_pro'] ?></td>
                                    <td>
                                    <a class="btn btn-primary btn-sm mt-2 fw-bold " href="update_Etudiant.php?id=<?php echo $etudiant['id'] ;?>" >Modifier</a>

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

        <!-- modal impression -->


        <script src="">
            document.getElementById('impripromo').addEventListener('click', function(e) {
            e.preventDefault(); // Empêche le comportement par défaut du lien
            document.getElementById('modalimprimerPromotion').style.display = 'flex'; // Ouvre le modal
        });

        </script>
    </div>
</body>
</html>