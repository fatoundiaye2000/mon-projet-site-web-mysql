<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Type de Retard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Ajouter un Type de Retard</h1>

<div>
    <form action="typeretardInsertController.php" method="POST">
        <label for="nom">Nom du Type de Retard :</label>
        <input type="text" id="nom" name="nom" placeholder="Nom du type de retard" required>

        <input type="submit" value="Ajouter">
    </form>
</div>

</body>
</html>
