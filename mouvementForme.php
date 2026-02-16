<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css"/>
    <title>Ajouter un Mouvement</title>
</head>
<body>

<h1>Ajouter un Mouvement</h1>

<div>
  <form action="mouvementInsertController.php" method="POST">
    
    <label for="numeroVol">Numéro de Vol :</label>
    <input type="text" id="numeroVol" name="numerovol" placeholder="Numéro de Vol" required>

    <label for="distance">Distance (km) :</label>
    <input type="number" id="distance" name="distance" placeholder="Distance (km)" step="0.1" required>

    <label for="nbPassagers">Nombre de Passagers :</label>
    <input type="number" id="nbPassagers" name="nbpassagers" placeholder="Nombre de Passagers" required>

    <label for="estIntracom">Intracommunautaire :</label>
    <select id="estIntracom" name="estintracom" required>
        <option value="">-- Sélectionnez --</option>
        <option value="1">Oui</option>
        <option value="0">Non</option>
    </select>

    <label for="dateDepart">Date et Heure de Départ :</label>
    <input type="datetime-local" id="dateDepart" name="dateheuredepart" required>

    <label for="dateArrivee">Date et Heure d'Arrivée :</label>
    <input type="datetime-local" id="dateArrivee" name="dateheurearrivee" required>

    <label for="dureeVol">Durée du Vol (minutes) :</label>
    <input type="number" id="dureeVol" name="dureevol" placeholder="Durée du Vol (minutes)" required>

    <label for="idAeroport">ID Aéroport :</label>
    <input type="number" id="idAeroport" name="id_aeroport" placeholder="ID Aéroport" required>

    <label for="idAvion">ID Avion :</label>
    <input type="number" id="idAvion" name="id_avion" placeholder="ID Avion" required>

    <input type="submit" value="Ajouter">

  </form>
</div>

</body>
</html>

