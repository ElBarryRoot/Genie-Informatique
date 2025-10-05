<?php 

// charger_etudiant.php
// Assure-toi que tu as bien une connexion à ta base de données

if (isset($_GET['matricule'])) {
    $matricule = $_GET['matricule'];

    // Connexion à la base de données (ajuste les paramètres selon ton config)
    $pdo = new PDO('mysql:host=localhost;dbname=gestion_departement', 'root', '');

    // Préparer la requête
    $stmt = $pdo->prepare("SELECT prenom, nom FROM etudiants WHERE matricule = ?");
    $stmt->execute([$matricule]);

    // // Récupérer le résultat
    $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($etudiant) {
        // Retourner les données sous forme JSON
        echo json_encode($etudiant);
    } else {
        // Si l'étudiant n'est pas trouvé, retourner null
        echo json_encode(null);
    }
}






// Inclure ton fichier de connexion à la base de données
// require_once '../fonctions/fonction.php';

// // Vérifier si l'ID de l'étudiant est passé en paramètre
// if (isset($_GET['id_etudiant'])) {
//     $idEtudiant = $_GET['id_etudiant'];

//     // Requête pour récupérer les informations de l'étudiant en fonction de l'ID
//     $pdo = bdd(); // Assure-toi que la fonction getPDO() existe et gère la connexion DB
//     $sql = "SELECT etudiants.prenom, etudiants.nom
//             FROM etudiants
//             WHERE etudiants.id_etudiant = :idEtudiant";

//     // Préparer et exécuter la requête
//     $stmt = $pdo->prepare($sql);
//     $stmt->bindParam(':id_etudiant', $idEtudiant, PDO::PARAM_INT);
//     $stmt->execute();

//     // Récupérer les résultats sous forme de tableau associatif
//     $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

//     if ($etudiant) {
//         // Si l'étudiant existe, retourner les informations en JSON
//         echo json_encode($etudiant);
//     } else {
//         // Si aucun étudiant n'est trouvé, retourner un tableau vide
//         echo json_encode([]);
//     }
// } else {
//     // Si l'ID de l'étudiant n'est pas fourni, retourner un tableau vide
//     echo json_encode([]);
// }




?>