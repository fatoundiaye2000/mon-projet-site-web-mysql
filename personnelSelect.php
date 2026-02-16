<?php
include_once('connexion.php');
try {
    // Préparer la requête pour récupérer les personnels
    $requete = "SELECT `id_personnel`, `nom`, `prenom`, `portable` FROM `personnel`";
    $statm = $connexion->prepare($requete);
    $statm->execute();

    // Récupérer les résultats sous forme de tableau associatif
    $personnelsArray = $statm->fetchAll(PDO::FETCH_ASSOC);

    // Débogage : afficher les résultats
    var_dump($personnelsArray);

} catch (PDOException $e) {
    // Gérer les erreurs
    echo '<option value="">Erreur lors du chargement des personnels</option>';
}
?>
