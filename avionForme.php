<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css"/>
    <title>Ajouter un Avion</title>
</head>
<body>

<h1>Ajouter un Avion</h1>

<div>
  <form action="avionInsertController.php" method="POST">
    

    <label for="numeroSerie">Numéro de Série :</label>
    <input type="text" id="numeroSerie" name="numeroSerie" placeholder="Numéro de Série" required>

    <label for="codeInterne">Code Interne :</label>
    <input type="text" id="codeInterne" name="codeInterne" placeholder="Code Interne" required>

    <label for="id_modele">ID Modèle :</label>
    <input type="number" id="id_modele" name="id_modele" placeholder="ID Modèle" required>

    <input type="submit" value="Ajouter">

  </form>
</div>

</body>
</html>










