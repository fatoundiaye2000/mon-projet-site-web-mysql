<?php include_once("navbar.php") ;?>


<table style = "width:100%;">
  <tr>
    <th>numéro de l'épreuve</th>
    <th>nom de l'épreuve</th>
    <th>lieu de l'épreuve</th>
    <th>durée de l'épreuve</th>
    <th>date de l'épreuve</th>
    <th>nombre de participant à l'épreuve</th>
    <th>matière évalué</th>
    
  </tr>

  <?php
  foreach($_GET as $cle=>$val){
    echo '<tr>
    <th>' . $val['id_epreuve'] . '</th>
    <th>' . $val['nomEpreuve'] . '</th>
    <th>' . $val['lieu'] . '</th>
    <th>' . $val['duree'] . '</th>
    <th>' . $val['dateEpreuve'] . '</th>
    <th>' . $val['nbparticipant'] . '</th>
    <th>' . $val['libelle'] . '</th>';
    $res=http_build_query($val);
     echo'
    <th><a href="epreuveDeleteController.php?id='.$val["id_epreuve"].'">supprimer</a>
    <a href="epreuveUpdateForm.php?'.$res.'">modifier</a></th>
  </tr>';}
 ?>

  </body>
</html>