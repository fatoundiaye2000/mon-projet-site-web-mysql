<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

try {
    // Requête SQL pour récupérer les données des mouvements
    $stmt = $connexion->query("
        SELECT 
            m.id_mouvement, 
            m.numerovol, 
            m.distance, 
            m.nbpassagers, 
            IF(m.estintracom = 1, 'Oui', 'Non') AS estintracom, 
            m.dateheuredepart, 
            m.dateheurearrivee, 
            m.dureevol, 
            a.nom AS aeroport_nom, 
            v.numeroserie AS avion_numeroserie
        FROM mouvement m
        JOIN aeroport a ON m.id_aeroport = a.id_aeroport
        JOIN avion v ON m.id_avion = v.id_avion
    ");

    // Récupérer les résultats sous forme de tableau associatif
    $mouvements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des mouvements sous forme de tableau
    echo "<h3>Liste des Mouvements</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<thead>
            <tr>
                <th>ID</th>
                <th>Numéro de Vol</th>
                <th>Distance (km)</th>
                <th>Passagers</th>
                <th>Intracommunautaire</th>
                <th>Départ</th>
                <th>Arrivée</th>
                <th>Durée (minutes)</th>
                <th>Aéroport</th>
                <th>Avion</th>
            </tr>
          </thead>";
    echo "<tbody>";
    foreach ($mouvements as $mouvement) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($mouvement['id_mouvement']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['numerovol']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['distance']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['nbpassagers']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['estintracom']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['dateheuredepart']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['dateheurearrivee']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['dureevol']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['aeroport_nom']) . "</td>";
        echo "<td>" . htmlspecialchars($mouvement['avion_numeroserie']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des mouvements : " . $e->getMessage();
}
?>
