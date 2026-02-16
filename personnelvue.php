<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête SQL pour récupérer les données du personnel
    $stmt = $connexion->query("
        SELECT id_personnel, nom, prenom, portable 
        FROM personnel
    ");

    // Récupérer les résultats sous forme de tableau associatif
    $personnels = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des personnels dans un tableau HTML
    echo "<h3>Liste du Personnel</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Portable</th>
            </tr>
          </thead>";
    echo "<tbody>";
    foreach ($personnels as $personnel) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($personnel['id_personnel']) . "</td>";
        echo "<td>" . htmlspecialchars($personnel['nom']) . "</td>";
        echo "<td>" . htmlspecialchars($personnel['prenom']) . "</td>";
        echo "<td>" . htmlspecialchars($personnel['portable']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération du personnel : " . $e->getMessage();
}
?>
