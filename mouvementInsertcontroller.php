<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

// Débogage : afficher les données POST
var_dump($_POST);

if (
    isset($_POST["numerovol"], $_POST["distance"], $_POST["nbpassagers"], $_POST["estintracom"], 
          $_POST["dateheuredepart"], $_POST["dateheurearrivee"], $_POST["dureevol"], 
          $_POST["id_aeroport"], $_POST["id_avion"])
) {
    try {
        // Requête d'insertion pour la table `mouvement`
        $req = "INSERT INTO mouvement (numerovol, distance, nbpassagers, estintracom, dateheuredepart, dateheurearrivee, dureevol, id_aeroport, id_avion) 
                VALUES (:numerovol, :distance, :nbpassagers, :estintracom, :dateheuredepart, :dateheurearrivee, :dureevol, :id_aeroport, :id_avion)";

        // Préparer la requête
        $stmt = $connexion->prepare($req);

        // Associer les paramètres de la requête avec les valeurs du formulaire
        $valeurs = array(
            ":numerovol" => $_POST["numerovol"],
            ":distance" => $_POST["distance"],
            ":nbpassagers" => $_POST["nbpassagers"],
            ":estintracom" => $_POST["estintracom"],
            ":dateheuredepart" => $_POST["dateheuredepart"],
            ":dateheurearrivee" => $_POST["dateheurearrivee"],
            ":dureevol" => $_POST["dureevol"],
            ":id_aeroport" => $_POST["id_aeroport"],
            ":id_avion" => $_POST["id_avion"]
        );

        // Exécuter la requête
        $resultat = $stmt->execute($valeurs);

        if ($resultat) {   
            // Redirection après succès
            header('Location: mouvementForme.php');
            exit();
        }
    } catch (PDOException $e) {
        // Afficher le message d'erreur
        echo "Erreur : " . $e->getMessage();
    }
} else { 
    // Message d'erreur si les champs ne sont pas tous remplis
    echo "Erreur : tous les champs sont requis.";
}
?>
