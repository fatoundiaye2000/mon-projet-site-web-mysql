<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

// Débogage : afficher les données POST
var_dump($_POST);

if (isset($_POST["modele_libelle"]) && isset($_POST["nbsieges"])) {
    try {
        // Modifier la requête avec le nom correct de la colonne
        $req = "INSERT INTO modele (libelle, nbsieges) VALUES (:libelle, :nbsieges)";
        
        // Préparer la requête
        $stmt = $connexion->prepare($req);
        
        // Liaison des paramètres avec les valeurs du formulaire
        $valeurs = array(
            ":libelle" => $_POST["modele_libelle"],  // Utiliser ":libelle" si la colonne s'appelle libelle
            ":nbsieges" => $_POST["nbsieges"]
        );

        // Exécuter la requête
        $resultat = $stmt->execute($valeurs);
        
        if ($resultat) {   
            // Redirection après succès
            header('Location: modeleForme.php');
            exit();
        }
    } catch (PDOException $e) {
        // Afficher le message d'erreur
        echo "Erreur : " . $e->getMessage();
    }
} else { 
    echo "Erreur : tous les champs sont requis.";
}
?>






