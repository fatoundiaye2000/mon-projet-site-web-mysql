<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

// Débogage : afficher les données POST
var_dump($_POST);

if (isset($_POST["oaci"]) && isset($_POST["aita"]) && isset($_POST["nom"]) && isset($_POST["latitude"]) && isset($_POST["longitude"])) {
    try {
        // Modifier la requête avec le nom correct de la colonne
        $req = "INSERT INTO aeroport (oaci, aita, nom, latitude, longitude) VALUES (:oaci, :aita, :nom, :latitude, :longitude)";
        
        // Préparer la requête
        $stmt = $connexion->prepare($req);
        
        // Liaison des paramètres avec les valeurs du formulaire
        $valeurs = array(
            ":oaci" => $_POST["oaci"],         // Code OACI
            ":aita" => $_POST["aita"],         // Code AITA
            ":nom" => $_POST["nom"],           // Nom de l'aéroport
            ":latitude" => $_POST["latitude"], // Latitude
            ":longitude" => $_POST["longitude"] // Longitude
        );

        // Exécuter la requête
        $resultat = $stmt->execute($valeurs);
        
        if ($resultat) {   
            // Redirection après succès
            header('Location: aeroportForme.php');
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

