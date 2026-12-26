<?php
function getAllPlantes($pdo , $felter = "" , $serch = "" ){
    $sql ="select p.*, c.nom as nom_de_categorie from plante p left join categorie c on p.categorie = c.id ";
    $condition =[];
    $prams =[];
    if ($felter !== ""){
      $condition[]= "c.id = ? ";
      $prams[]=$felter;
    }
    if ($serch !== ""){
        $condition[]= " p.nom like ? ";
        $prams[] = "%" . $serch .  "%";
    }
    if (count($condition) > 0 ){
        $sql .= " WHERE " . implode(" AND " , $condition);

    }
    $sql .= " order by p.nom";

   $query =$pdo->prepare($sql);
   $query->execute($prams);
   $plantes = $query->fetchAll();
   return $plantes;
}
