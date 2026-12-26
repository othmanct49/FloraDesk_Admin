<?php
function getAllPlantes($pdo , $nom , $categorie ,  $prix , $stock , $seuil_alerte  ){
   $query =$pdo->prepare("INSERT INTO plante (nom , categorie , prix , stock , seuil_alerte) values($nom , $categorie ,  $prix , $stock , $seuil_alerte) ");
   $query->execute();
}