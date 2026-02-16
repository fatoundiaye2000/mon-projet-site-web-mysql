<?php
require 'connexion.php';

$tableName = $_GET['table'] ?? '';
$id = $_GET['id'] ?? '';
if (!$tableName || !$id) {
    die("Table ou ID non spécifié !");
}

$query = $connexion->query("DESCRIBE $tableName");
$columns = $query->fetchAll(PDO::FETCH_ASSOC);

$query = $connexion->prepare("SELECT * FROM $tableName WHERE " . $columns[0]['Field'] . " = ?");
$query->execute([$id]);
$row = $query->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $setClause = implode(', ', array_map(fn($col) => "$col = ?", array_keys($_POST)));
        $query = $connexion->prepare("UPDATE $tableName SET $setClause WHERE " . $columns[0]['Field'] . " = ?");
        $query->execute([...array_values($_POST), $id]);

        header("Location: table.php?name=$tableName");
        exit();
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un enregistrement</title>
</head>
<body>
    <h1>Modifier un enregistrement dans la table : <?= $tableName ?></h1>
    <form method="POST">
        <?php foreach ($columns as $column) : ?>
            <label><?= $column['Field'] ?> :</label>
            <input type="text" name="<?= $column['Field'] ?>" value="<?= htmlspecialchars($row[$column['Field']]) ?>" required>
            <br>
        <?php endforeach; ?>
        <button type="submit">Modifier</button>
    </form>
    <a href="table.php?name=<?= $tableName ?>">Retour</a>
</body>
</html>

