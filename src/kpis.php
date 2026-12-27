<?php
function Especes ($pdo){
    $sql='SELECT count(p.id) from plante';
    $query = $pdo->prepare($sql); 
  $query->execute();
    $query = $query->fetch();
    return $query;
}