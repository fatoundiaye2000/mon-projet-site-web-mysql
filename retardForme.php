<!DOCTYPE html>
<html>
<head>
    <link rel="styleSheet" href="css/style.css"/>
</head>
<body>

<h1>Ajouter un retard</h1>

<div>
  <form action="retardInsertController.php" method="POST">

    <label for="raison">Raison</label>
    <input type="text" id="raison" name="raison" placeholder="Raison" required>

    <label for="duree">Durée</label>
    <input type="number" id="duree" name="duree" placeholder="Durée (en minutes)" required>

    <label for="id_mouvement">ID Mouvement</label>
    <input type="number" id="id_mouvement" name="id_mouvement" placeholder="ID Mouvement" required>

    <label for="id_typeretard">ID Type Retard</label>
    <input type="number" id="id_typeretard" name="id_typeretard" placeholder="ID Type Retard" required>

    <input type="submit" value="Ajouter">

  </form>
</div>

</body>
</html>
