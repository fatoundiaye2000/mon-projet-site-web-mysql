<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css"/>
    <title>Ajouter un Aéroport</title>
</head>
<body>

<h1>Ajouter un Aéroport</h1>

<div>
  <form action="aeroportInsertController.php" method="POST">

    <label for="oaci">Code OACI :</label>
    <input type="text" id="oaci" name="oaci" placeholder="Code OACI" required>

    <label for="aita">Code AITA :</label>
    <input type="text" id="aita" name="aita" placeholder="Code AITA" required>

    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" placeholder="Nom de l'aéroport" required>

    <label for="latitude">Latitude :</label>
    <input type="number" id="latitude" name="latitude" placeholder="Latitude" step="0.000001" required>

    <label for="longitude">Longitude :</label>
    <input type="number" id="longitude" name="longitude" placeholder="Longitude" step="0.000001" required>

    <input type="submit" value="Ajouter">

  </form>
</div>

</body>
</html>
