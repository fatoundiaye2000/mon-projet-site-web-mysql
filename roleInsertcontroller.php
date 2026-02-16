<?php

// Se connecter à la base de donnée

include_once("connexion.php");
var_dump($_POST);

if(isset($_POST["role_libelle"])) {

  $req = "INSERT INTO role(`libelle`) VALUES (:role_libelle)" ;
 // preparer la requete
  $stamt = $connexion->prepare($req);

  $valeur = array(":role_libelle"=>$_POST["role_libelle"]);
  $resultat = $stamt->execute($valeur);
  if ($resultat){   
    // Session
     header('location:roleForm.php');
  }else {
    echo '<script> alert(" erreur requete");  window.location.href="roleForm.php";</script>';
  }
   
} else { echo " erreur post" ;}
 
?>



