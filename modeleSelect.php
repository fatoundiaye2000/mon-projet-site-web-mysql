<?php
include_once('connexion.php');
try {
   
  $requete = "SELECT `id_modele`, `libelle`, `nbsieges` FROM `modele`";
 $statm =  $connexion->prepare($requete);
 $statm->execute();
 $modelesArray =  $statm ->fetchAll(PDO::FETCH_ASSOC);
 var_dump($modelesArray);

 } catch (PDOException $e) {
                echo '<option value="">Erreur lors du chargement des modèles</option>';
            }
  ?>