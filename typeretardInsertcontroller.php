<?php
// Inclure la connexion à la base de données
include_once('connexion.php');

if (isset($_POST["nom"])) {
    try {
        // Requête d'insertion pour la table `typeretard`
        $requete = "INSERT INTO typeretard (nom) VALUES (:nom)";
        
        // Préparation de la requête
        $stmt = $connexion->prepare($requete);
        
        // Liaison des paramètres avec les valeurs du formulaire
        $valeurs = array(
            ":nom" => $_POST["nom"]
        );

        // Exécution de la requête
        $resultat = $stmt->execute($valeurs);
        
        if ($resultat) {
            // Redirection après succès
            header('Location: typeretardForme.php');
            exit();
        } else {
            echo "Une erreur est survenue lors de l'ajout du type de retard.";
        }
    } catch (PDOException $e) {
        // Gestion des erreurs en cas d'exception
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "Erreur : tous les champs sont requis.";
}
?>
