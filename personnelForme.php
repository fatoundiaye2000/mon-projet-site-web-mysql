<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css"/>
    <title>Ajouter un Personnel</title>
</head>
<body>

<h1>Ajouter un Personnel</h1>

<div>
  <form action="personnelInsertController.php" method="POST">

    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" placeholder="Nom" required>

    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>

    <label for="portable">Portable :</label>
    <input type="text" id="portable" name="portable" placeholder="Numéro de portable" required>

    <input type="submit" value="Ajouter">
  </form>
</div>

</body>
</html>
