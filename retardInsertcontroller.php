<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

// Débogage : afficher les données POST
var_dump($_POST);

if (isset($_POST["raison"]) && isset($_POST["duree"]) && isset($_POST["id_mouvement"]) && isset($_POST["id_typeretard"])) {
    try {
        // Requête pour insérer un retard dans la table `retard`
        $req = "INSERT INTO retard (raison, duree, id_mouvement, id_typeretard) VALUES (:raison, :duree, :id_mouvement, :id_typeretard)";
        
        // Préparer la requête
        $stmt = $connexion->prepare($req);
        
        // Liaison des paramètres avec les valeurs du formulaire
        $valeurs = array(
            ":raison" => $_POST["raison"],
            ":duree" => $_POST["duree"],
            ":id_mouvement" => $_POST["id_mouvement"],
            ":id_typeretard" => $_POST["id_typeretard"]
        );

        // Exécuter la requête
        $resultat = $stmt->execute($valeurs);
        
        if ($resultat) {
            // Redirection après succès
            header('Location: retardForme.php');
            exit();
        } else {
            echo "Une erreur est survenue lors de l'insertion des données.";
        }
    } catch (PDOException $e) {
        // Afficher le message d'erreur en cas d'exception
        echo "Erreur : " . $e->getMessage();
    }
} else {
    // Si un ou plusieurs champs sont manquants
    echo "Erreur : tous les champs sont requis.";
}
?>
