<?php

// Se connecter à la base de donnée

include_once("connexion.php");
var_dump($_POST);

if(isset($_POST["langue_libelle"])) {
  try {
  $req = "INSERT INTO langue(libelle) VALUES (:langue_libelle)" ;
 // preparer la requete
  $stamt = $connexion->prepare($req);

  $valeur = array(":langue_libelle"=>$_POST["langue_libelle"]);
  $resultat = $stamt->execute($valeur);
  if ($resultat){   
    // Session
     header('location:langueForm.php');
  }
} catch (Exception $e){
    var_dump($e->getMessage()) ;
  }
   
} else { echo " erreur post" ;}
 
?>

