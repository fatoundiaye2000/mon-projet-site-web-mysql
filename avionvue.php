<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête SQL corrigée pour correspondre aux noms de colonnes et tables
    $stmt = $connexion->query("
        SELECT avion.id_avion, avion.numeroserie, avion.codeinterne, modele.libelle AS nom_modele
        FROM avion
        JOIN modele ON avion.id_modele = modele.id_modele
    ");

    // Récupérer les résultats sous forme de tableau associatif
    $avions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des avions dans une liste HTML
    echo "<h3>Liste des Avions</h3>";
    echo "<ul>";
    foreach ($avions as $avion) {
        echo "<li>";
        echo "Numéro de Série : " . htmlspecialchars($avion['numeroserie']) . " | ";
        echo "Code Interne : " . htmlspecialchars($avion['codeinterne']) . " | ";
        echo "Modèle : " . htmlspecialchars($avion['nom_modele']);
        echo "</li>";
    }
    echo "</ul>";

} catch (PDOException $e) {
    // Afficher un message d'erreur en cas de problème
    echo "Erreur lors de la récupération des avions : " . $e->getMessage();
}
?>
