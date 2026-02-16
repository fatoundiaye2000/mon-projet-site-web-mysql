<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête SQL pour récupérer les données des types de retard
    $stmt = $connexion->query("
        SELECT id_typeretard, nom 
        FROM typeretard
    ");

    // Récupérer les résultats sous forme de tableau associatif
    $typesRetard = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des types de retard sous forme de tableau HTML
    echo "<h3>Liste des Types de Retard</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
            </tr>
          </thead>";
    echo "<tbody>";
    foreach ($typesRetard as $type) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($type['id_typeretard']) . "</td>";
        echo "<td>" . htmlspecialchars($type['nom']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des types de retard : " . $e->getMessage();
}
?>
