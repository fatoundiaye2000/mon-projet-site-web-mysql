<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Épreuve</title>
    <link rel="stylesheet" href="css/style.css"/>
</head>
<body>

<?php include_once('navbar.php'); ?>  <!-- Barre de navigation -->
<?php include_once('strangeKeyMatiereSelect.php'); ?>  <!-- Récupération des matières -->

<div>
    <h3>Ajouter une Épreuve</h3>
    <form action="epreuveInsertController.php" method="POST">
        
        <label for="nom">Type de l'épreuve :</label>
        <input type="text" id="nom" name="nom" placeholder="Type de l'épreuve" required>

        <label for="lieu">Lieu de l'épreuve :</label>
        <input type="text" id="lieu" name="lieu" placeholder="Lieu de l'épreuve" required>

        <label for="duree">Durée de l'épreuve :</label>
        <input type="time" id="duree" name="duree" required>

        <label for="dateEpreuve">Date de l'épreuve :</label>
        <input type="date" id="dateEpreuve" name="dateEpreuve" required>

        <label for="nbparticipant">Nombre de participants :</label>
        <input type="number" id="nbparticipant" name="nbparticipant" placeholder="Nombre d'étudiants" min="1" required>

        <label for="id_matiere">Pour quelle matière :</label>
        <select name="id_matiere" id="id_matiere" required>
            <option value="">--Veuillez choisir une matière--</option>
            <?php
            // Boucle pour afficher les matières
            if (!empty($matieresArray)) {
                foreach ($matieresArray as $val) {
                    echo '<option value="' . htmlspecialchars($val['id_matiere']) . '">' . htmlspecialchars($val['libelle']) . '</option>';
                }
            } else {
                echo '<option value="">Aucune matière disponible</option>';
            }
            ?>
        </select>

        <input type="submit" value="Ajouter">
    </form>
</div>

</body>
</html>
