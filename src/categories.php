<?php
function getAllcategorie($pdo){
   $query =$pdo->prepare("select nom as nom_de_categorie from  categorie order by nom");
   $query->execute();
   $categorie= $query->fetchAll();
   return $categorie;
}