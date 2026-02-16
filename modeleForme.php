<!DOCTYPE html>
<html>
<head>
    <link rel="styleSheet" href="css/style.css"/>
</head>
<body>

<h1>Ajouter un modele</h1>

<div>
  <form action="modeleInsertController.php" method="POST">

    <label for="fname">modele</label>
    <input type="text" id="fname" name="modele_libelle" placeholder="Libelle">

    <label for="nbsieges">nb sieges :</label>
    <input type="number" id="nbsieges" name="nbsieges" placeholder="nb sieges" required>

    <input type="submit" value="Ajouter">

  </form>
</div>

</body>
</html>






