<?php
require 'connexion.php';

try {
    // Récupérer toutes les tables de la base de données
    $query = $connexion->query("SHOW TABLES");
    $tables = $query->fetchAll(PDO::FETCH_NUM);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Lien vers le fichier CSS -->
    <title>Gestion des Tables</title>
</head>
<body>
    <div class="container">
        <h1>Tables disponibles dans la base de données</h1>

        <!-- Message de connexion réussie -->
        <div class="message">
            Connexion réussie à la base <strong>mission3</strong>.
        </div>

        <ul>
            <?php foreach ($tables as $table) : ?>
                <li>
                    <a href="table.php?name=<?= htmlspecialchars($table[0]) ?>">
                        <?= htmlspecialchars($table[0]) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>




