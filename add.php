<?php
require 'connexion.php';

$tableName = $_GET['table'] ?? '';
if (!$tableName) {
    die("Aucune table spécifiée !");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $columns = array_keys($_POST);
        $values = array_values($_POST);

        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $query = $connexion->prepare("INSERT INTO $tableName (" . implode(', ', $columns) . ") VALUES ($placeholders)");
        $query->execute($values);

        header("Location: table.php?name=$tableName");
        exit();
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}

$query = $connexion->query("DESCRIBE $tableName");
$columns = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un enregistrement</title>
</head>
<body>
    <h1>Ajouter un enregistrement dans la table : <?= $tableName ?></h1>
    <form method="POST">
        <?php foreach ($columns as $column) : ?>
            <label><?= $column['Field'] ?> :</label>
            <input type="text" name="<?= $column['Field'] ?>" required>
            <br>
        <?php endforeach; ?>
        <button type="submit">Ajouter</button>
    </form>
    <a href="table.php?name=<?= $tableName ?>">Retour</a>
</body>
</html>

