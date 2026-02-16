
<?php
// Se connecter à la base de données
include_once("connexion.php");

// Débogage : afficher les données POST
var_dump($_POST);

// Vérifier si tous les champs sont remplis
if (isset($_POST["numeroSerie"], $_POST["codeInterne"], $_POST["id_modele"]) && !empty($_POST["numeroSerie"]) && !empty($_POST["codeInterne"]) && !empty($_POST["id_modele"])) {
    
    // Préparer la requête d'insertion
    $req = "INSERT INTO avion (numeroSerie, codeInterne, id_modele) VALUES (:numeroSerie, :codeInterne, :id_modele)";
    $stmt = $connexion->prepare($req);

    // Lier les valeurs aux paramètres de la requête
    $valeurs = array(
        ":numeroSerie" => $_POST["numeroSerie"],
        ":codeInterne" => $_POST["codeInterne"],
        ":id_modele" => $_POST["id_modele"]
    );

    // Exécuter la requête
    try {
        $resultat = $stmt->execute($valeurs);
        if ($resultat) {
            // Rediriger vers le formulaire après succès
            header('Location: avionForm.php');
            exit();
        } else {
            echo '<script>alert("Erreur lors de l\'insertion."); window.location.href="avionForm.php";</script>';
        }
    } catch (PDOException $e) {
        echo "Erreur lors de l'insertion : " . $e->getMessage();
    }

} else {
    // Si les données ne sont pas reçues correctement
    echo "Erreur : tous les champs sont requis.";
}
?>
