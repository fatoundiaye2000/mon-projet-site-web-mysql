<?php
include_once('connexion.php');
try {
    // Préparer la requête pour récupérer les mouvements
    $requete = "SELECT `id_mouvement`, `numerovol`, `distance`, `nbpassagers`, `estintracom`, `dateheuredepart`, `dateheurearrivee`, `dureevol`, `id_aeroport`, `id_avion` FROM `mouvement`";
    $statm = $connexion->prepare($requete);
    $statm->execute();

    // Récupérer les résultats sous forme de tableau associatif
    $mouvementsArray = $statm->fetchAll(PDO::FETCH_ASSOC);

    // Débogage : afficher les résultats
    var_dump($mouvementsArray);

} catch (PDOException $e) {
    // Gérer les erreurs
    echo '<option value="">Erreur lors du chargement des mouvements</option>';
}
?>
