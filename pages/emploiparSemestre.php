<?php
require_once '../fonctions/fonction.php';
extract($_POST);

$semestres= listeSemestre();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi par semestre</title>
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

    <div id="modalimprimerPromotion" class="">
            <div class="">
                <hr>
                <div class="row">
                    <div class="col-8">
                        <div class="card car-shadow  d-flex">
                    
                    <form action="../imprimable/imprimemploi.php" method="post" class="form-group" >
                        <div class="row d-flex">
                            <div class="col-4 text-center">
                                <h6>Choisissez un semestre</h6>
                            </div>
                            <div class="col-4">
                                <label class="form-label p-3" for="semestre">Promotion</label>
                                <select class="form-control mb-2" name="semestre" id="" required >
                                <?php foreach($semestres as $list): ?>
                                    <option value="<?php echo $list['id_se'] ?> "> <?= $list['libelle'] ?> </option>
                                    <?php endforeach;  ?>
                                </select>
                            </div>
                            <div class="col-4">
                                <button class="btn btn-primary text-white mt-5" type="submit" name="valider">Imprimer</button>
                            </div>
                        </div>
                    </form>
                </div>
           </div>
       </div>


                    </div>
                </div>
             

        <script src="">
            document.getElementById('impripromo').addEventListener('click', function(e) {
            e.preventDefault(); // Empêche le comportement par défaut du lien
            document.getElementById('modalimprimerPromotion').style.display = 'flex'; // Ouvre le modal
        });

        </script>
    </div>
</body>
</html>