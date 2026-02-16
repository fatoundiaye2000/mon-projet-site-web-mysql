<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête SQL pour récupérer les données des retards
    $stmt = $connexion->query("
        SELECT 
            r.id_retard, 
            r.raison, 
            r.duree, 
            m.numerovol AS mouvement, 
            t.nom AS typeretard
        FROM retard r
        JOIN mouvement m ON r.id_mouvement = m.id_mouvement
        JOIN typeretard t ON r.id_typeretard = t.id_typeretard
    ");

    // Récupérer les résultats sous forme de tableau associatif
    $retards = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des retards sous forme de tableau HTML
    echo "<h3>Liste des Retards</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead>
            <tr>
                <th>ID</th>
                <th>Raison</th>
                <th>Durée</th>
                <th>Mouvement</th>
                <th>Type de Retard</th>
            </tr>
          </thead>";
    echo "<tbody>";
    foreach ($retards as $retard) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($retard['id_retard']) . "</td>";
        echo "<td>" . htmlspecialchars($retard['raison']) . "</td>";
        echo "<td>" . htmlspecialchars($retard['duree']) . "</td>";
        echo "<td>" . htmlspecialchars($retard['mouvement']) . "</td>";
        echo "<td>" . htmlspecialchars($retard['typeretard']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des retards : " . $e->getMessage();
}
?>
