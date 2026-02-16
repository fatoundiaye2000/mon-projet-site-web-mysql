<?php
include_once('connect.php');
   
  $requete = "SELECT `id_matiere`, `libelle` FROM `matiere` ";
 
 
  $statm =  $connect->prepare($requete);
$statm->execute();
 
  $matieresArray =  $statm ->fetchAll(PDO::FETCH_ASSOC);

  ?>
