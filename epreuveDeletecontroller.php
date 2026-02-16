<?php
include_once('connect.php');

if ( isset($_GET['id'])){
   
  $requete = "DELETE FROM `epreuve` where id_epreuve=:id_epreuve ";
 
 
  $statm =  $connect->prepare($requete);
$statm->execute(array(":id_epreuve"=>$_GET['id']));
 
  $epreuvesArray =  $statm ->fetchAll(PDO::FETCH_ASSOC);
 
 
  if (!empty($epreuvessArray)){
    
  $res = http_build_query($epreuvesArray);
  header('location:index.php?');
    
    
  }else {
    echo '<script> alert("votre table est vide");  window.location.href="epreuveIndexVue.php";</script>';
    header('location:index.php?');

  }

}

?>