<?php
require 'config.php';
require 'src/command.php';
require 'includes/header.php';
$commande = getAllComand($pdo)
?>
<div class="overflow-x-auto rounded-lg border border-line-strong bg-white">
<table class="w-full text-left text-sm" >
    <thead class="bg-leaf-50 text-xs tracking-wider text-ink-soft uppercase" >
    <tr>
        <th class="px-4 py-3" > commande id </th>
        <th class="px-4 py-3" > nom de client </th>
        <th class="px-4 py-3" > date de commande </th>
        <th class="px-4 py-3" > status de commande </th>
        <th class="px-4 py-3 " > total </th>
        <th class="px-4 py-3" > Détail </th>
</tr>
    </thead>
    <tbody>
        <?php foreach($commande as $cmd): ?>
         <tr>
            <td> <?= htmlspecialchars($cmd['id']) ?> </td>
            <td> <?= htmlspecialchars($cmd['nom']) ?> </td>
            <td> <?= htmlspecialchars($cmd['date_commande']) ?> </td>
            <td> <?= htmlspecialchars($cmd['status_commande']) ?> </td>
            <td> <?= htmlspecialchars($cmd['total']) ?> </td>
          <td> <a href="commandedetails.php?id=<?= htmlspecialchars($cmd['id']) ?>">Détail</a> </td>
        </tr>
        <?php endforeach; ?>
        </tbody>

</table>
</div>