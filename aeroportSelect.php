<?php 
include_once('connexion.php');
try {
    // Préparer la requête pour récupérer les données de la table `aeroport`
    $requete = "SELECT `id_aeroport`, `oaci`, `aita`, `nom`, `latitude`, `longitude` FROM `aeroport`";
    $statm = $connexion->prepare($requete);
    $statm->execute();

    // Récupérer les résultats sous forme de tableau associatif
    $aeroportsArray = $statm->fetchAll(PDO::FETCH_ASSOC);

    // Débogage : afficher le contenu du tableau
    var_dump($aeroportsArray);

} catch (PDOException $e) {
    // Gérer les erreurs en cas d'échec
    echo '<option value="">Erreur lors du chargement des aéroports</option>';
}
?>
