<?php
require 'connexion.php'; // Inclure la connexion à la base de données

// Récupérer le nom de la table depuis l'URL
$tableName = $_GET['table'] ?? null;

// Vérification : le nom de la table est requis
if (!$tableName) {
    die("Aucune table spécifiée !");
}

// Vérification de sécurité : liste blanche des tables autorisées
$allowedTables = ['aeroport', 'avion', 'epreuve', 'langue', 'matiere', 'modele', 'mouvement', 'personnel', 'retard', 'role', 'typeretard'];
if (!in_array($tableName, $allowedTables)) {
    die("Table non autorisée !");
}

try {
    // Supprimer la table
    $req = "DROP TABLE $tableName";
    $connexion->exec($req);

    // Rediriger vers index.php avec un message de succès
    header("Location: index.php?message=La table '$tableName' a été supprimée avec succès !");
    exit();
} catch (PDOException $e) {
    die("Erreur lors de la suppression de la table : " . $e->getMessage());
}
?>

