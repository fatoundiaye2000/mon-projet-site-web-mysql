<?php
require 'connexion.php';

$tableName = $_GET['name'] ?? '';
if (!$tableName) {
    die("Aucune table spécifiée !");
}

try {
    // Récupère les colonnes et les données de la table
    $query = $connexion->query("DESCRIBE $tableName");
    $columns = $query->fetchAll(PDO::FETCH_ASSOC);

    $query = $connexion->query("SELECT * FROM $tableName");
    $rows = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table : <?= $tableName ?></title>
</head>
<body>
    <h1>Gestion de la table : <?= $tableName ?></h1>
    <a href="index.php">Retour à la liste des tables</a>
    <table border="1">
        <thead>
            <tr>
                <?php foreach ($columns as $column) : ?>
                    <th><?= $column['Field'] ?></th>
                <?php endforeach; ?>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) : ?>
                <tr>
                    <?php foreach ($columns as $column) : ?>
                        <td><?= htmlspecialchars($row[$column['Field']]) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <a href="edit.php?table=<?= $tableName ?>&id=<?= $row[$columns[0]['Field']] ?>">Modifier</a>
                        <a href="delete.php?table=<?= $tableName ?>&id=<?= $row[$columns[0]['Field']] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="add.php?table=<?= $tableName ?>">Ajouter un enregistrement</a>
</body>
</html>

