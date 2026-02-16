<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête SQL pour récupérer les données des aéroports
    $stmt = $connexion->query("
        SELECT id_aeroport, oaci, aita, nom, latitude, longitude
        FROM aeroport
    ");

    // Récupérer les résultats sous forme de tableau associatif
    $aeroports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Afficher les données dans une liste HTML
    echo "<h3>Liste des Aéroports</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead>
            <tr>
                <th>ID</th>
                <th>OACI</th>
                <th>AITA</th>
                <th>Nom</th>
                <th>Latitude</th>
                <th>Longitude</th>
            </tr>
          </thead>";
    echo "<tbody>";
    foreach ($aeroports as $aeroport) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($aeroport['id_aeroport']) . "</td>";
        echo "<td>" . htmlspecialchars($aeroport['oaci']) . "</td>";
        echo "<td>" . htmlspecialchars($aeroport['aita']) . "</td>";
        echo "<td>" . htmlspecialchars($aeroport['nom']) . "</td>";
        echo "<td>" . htmlspecialchars($aeroport['latitude']) . "</td>";
        echo "<td>" . htmlspecialchars($aeroport['longitude']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des aéroports : " . $e->getMessage();
}
?>
