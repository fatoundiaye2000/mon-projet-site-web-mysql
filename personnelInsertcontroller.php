<?php
// Inclure la connexion à la base de données
include_once("connexion.php");

if (isset($_POST["nom"], $_POST["prenom"], $_POST["portable"])) {
    try {
        // Préparer la requête SQL
        $req = "
            INSERT INTO personnel (nom, prenom, portable) 
            VALUES (:nom, :prenom, :portable)
        ";
        $stmt = $connexion->prepare($req);

        // Associer les valeurs aux paramètres
        $valeurs = [
            ":nom" => $_POST["nom"],
            ":prenom" => $_POST["prenom"],
            ":portable" => $_POST["portable"]
        ];

        // Exécuter la requête
        $resultat = $stmt->execute($valeurs);

        if ($resultat) {
            // Redirection en cas de succès
            header('Location: personnelForme.php');
            exit();
        } else {
            echo '<script>alert("Erreur lors de l\'insertion."); window.location.href="personnelForme.php";</script>';
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "Erreur : tous les champs sont requis.";
}
?>
