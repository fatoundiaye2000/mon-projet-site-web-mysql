<?php
include_once('connexion.php');
try {
    // Requête pour sélectionner les informations des retards
    $requete = "SELECT `id_retard`, `raison`, `duree`, `id_mouvement`, `id_typeretard` FROM `retard`";
    
    // Préparation de la requête
    $statm = $connexion->prepare($requete);
    
    // Exécution de la requête
    $statm->execute();
    
    // Récupérer tous les résultats sous forme de tableau associatif
    $retardsArray = $statm->fetchAll(PDO::FETCH_ASSOC);
    
    // Débogage : afficher les résultats
    var_dump($retardsArray);

} catch (PDOException $e) {
    // Gestion des erreurs en cas d'échec de la requête
    echo '<option value="">Erreur lors du chargement des retards</option>';
}
?>
