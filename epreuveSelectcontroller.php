<?php
include_once('connect.php');
   
  $requete = "SELECT `id_epreuve`, `nomEpreuve`, `lieu`, `duree`, `dateEpreuve`, `nbparticipant`, `libelle` FROM `epreuve`,`matiere` WHERE epreuve.id_matiere = matiere.id_matiere ";
 
 
  $statm =  $connect->prepare($requete);
$statm->execute();
 
  $epreuvesArray =  $statm ->fetchAll(PDO::FETCH_ASSOC);
 
 
  if (!empty($epreuvesArray)){
    
  $res = http_build_query($epreuvesArray);
    
     header('location:epreuveListe.php?'.$res);
  }else {
    echo '<script> alert("votre table est vide");  window.location.href="epreuveIndexVue.php";</script>';
  header('location:index.php?');

  }




  ?>