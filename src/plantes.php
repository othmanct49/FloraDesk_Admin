<?php
function getAllPlantes($pdo){
   $query =$pdo->prepare("select p.*, c.nom as nom_de_categorie from plante p left join categorie c on p.categorie = c.id order by p.nom");
   $query->execute();
   $plantes = $query->fetchAll();
   return $plantes;
}
