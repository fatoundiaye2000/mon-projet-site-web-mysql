<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Avion</title>
</head>
<body>
    <h3>Ajouter un Avion</h3>
    <form action="avionInsertController.php" method="POST">
        <label for="numeroserie">Numéro de Série :</label>
        <input type="text" id="numeroserie" name="numeroserie" placeholder="Numéro de série" required>

        <label for="codeinterne">Code Interne :</label>
        <input type="text" id="codeinterne" name="codeinterne" placeholder="Code interne" required>

        <label for="id_modele">Modèle :</label>
        <select name="id_modele" id="id_modele" required>
            <option value="">--Veuillez choisir un modèle--</option>
            <?php
            // Inclure le fichier de connexion à la base de données
            include_once('modeleSelect.php');

          
                // Requête pour récupérer les modèles
              
                // Afficher les options dans le menu déroulant
                foreach ($modelesArray as $modele) {
                    echo '<option value="' . htmlspecialchars($modele['id_modele']) . '">'
                        . htmlspecialchars($modele['libelle']) . " - " . htmlspecialchars($modele['nbsieges']) . " sièges"
                        . '</option>';
                }
           
            ?>
        </select>

        <input type="submit" value="Ajouter">
    </form>
</body>
</html>
