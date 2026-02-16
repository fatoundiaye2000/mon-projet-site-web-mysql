<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête pour récupérer toutes les roles
    $stmt = $connexion->query("SELECT * FROM role");
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>Liste des roles</h3>";
    echo "<ul>";
    foreach ($roles as $role) {
        echo "<li>" . htmlspecialchars($role['libelle']) . "</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des roles : " . $e->getMessage();
}
?>
