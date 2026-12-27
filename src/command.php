<?php
function getAllComand ($pdo){
    $sql= "SELECT cmd.id, c.nom , cmd.date_commande , cmd.status_commande  , SUM(quantite*prix_unitaire) as total  
    from commande cmd join  plante_commande pc
     on pc.commande_id = cmd.id  
     join client c 
     on cmd.client_id = c.id
     group by   cmd.id 
     order by  cmd.date_commande desc";
     $query =$pdo->prepare($sql);
     $query->execute();
     $commande = $query->fetchAll();
     return $commande;
}