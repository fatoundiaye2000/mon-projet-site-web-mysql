<?php
// Inclure la connexion à la base de données
include_once('connexion.php');
try {
    // Requête pour sélectionner les informations des types de retard
    $requete = "SELECT `id_typeretard`, `nom` FROM `typeretard`";
    
    // Préparation de la requête
    $statm = $connexion->prepare($requete);
    
    // Exécution de la requête
    $statm->execute();
    
    // Récupérer tous les résultats sous forme de tableau associatif
    $typeretardsArray = $statm->fetchAll(PDO::FETCH_ASSOC);
    
    // Débogage : afficher les résultats
    var_dump($typeretardsArray);

} catch (PDOException $e) {
    // Gestion des erreurs en cas d'échec de la requête
    echo '<option value="">Erreur lors du chargement des types de retard</option>';
}
?>

