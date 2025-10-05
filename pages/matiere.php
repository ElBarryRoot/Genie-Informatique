<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/js/bootstrap.js">
    <title>Document</title>
</head>
<body>
    <div class="row ">
        <div class="col-4 text-center">
            Ajout Matières
        </div>
    </div>
    <div class="container">
        <form action="" method="post" class="form-group">
            <div class="row">
                <div class="col-2">
                    <label for="libelle">libellé</label>
                    <input type="text" class="form-control" name="libelle" pattern="^[A-Z-a]" >
                </div>
            </div>
            <div class="row">
                <div class="col-2">
                    <label for="prof charger du cours">prof charger du cours</label>
                    <select class="form-control" name="" id="" required >
                        <?php foreach($prof as $list): ?>
                            <option value="<?php echo $list['id'] ?> "> <?= $list['nom'].' '.$list['prenom']; ?> </option>
                        <?php endforeach;  ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-2">
                    <label for="semestre">Semestre</label>
                    <select class="form-control" name="promotion" id="" required >
                        <?php foreach($semestre as $list): ?>
                            <option value="<?php echo $list['id_se'] ?> "> <?= $list['libelle'] ?> </option>
                        <?php endforeach;  ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-2">
                    <input class="btn mt-3 btn-lg bg-info btn-button text-white fw-bold  h-70"  type="submit" name="ajouter" value="Ajouter">
                </div>
                    <div class="row">
                        <div class="col-2">
                            <a href="afficheEnseignant.php" class="btn btn-button bg- fw-bold  mt-3 text-white btn-lg bg-secondary " name="retour" type="submit"> retour</a>
                        </div>
                    </div>
                </div>

        </form>
    </div>
</body>
</html>