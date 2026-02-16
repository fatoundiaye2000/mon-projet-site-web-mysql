<?php
include_once("connexion.php");

if (isset($_POST['nom'], $_POST['lieu'], $_POST['duree'], $_POST['dateEpreuve'], $_POST['nbparticipant'], $_POST['id_matiere'])) {
    try {
        // Requête d'insertion
        $stmt = $connexion->prepare("
            INSERT INTO epreuve (nom, lieu, duree, dateEpreuve, nbparticipant, id_matiere) 
            VALUES (:nom, :lieu, :duree, :dateEpreuve, :nbparticipant, :id_matiere)
        ");
        // Exécution de la requête avec les valeurs du formulaire
        $stmt->execute([
            ':nom' => htmlspecialchars($_POST['nom']),
            ':lieu' => htmlspecialchars($_POST['lieu']),
            ':duree' => $_POST['duree'],
            ':dateEpreuve' => $_POST['dateEpreuve'],
            ':nbparticipant' => (int)$_POST['nbparticipant'],
            ':id_matiere' => (int)$_POST['id_matiere']
        ]);

        echo "Épreuve ajoutée avec succès !";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "Tous les champs sont requis.";
}
?>
