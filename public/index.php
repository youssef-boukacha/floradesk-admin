<?php 
require_once __DIR__ . '/../functions/categories.php';
require_once __DIR__ . '/../functions/plantes.php';
require_once __DIR__ . '/includes/header.php';

$plantes = getAllPlantes();
?>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Prix</th>
        <th>Stock</th>
</tr>
<?php foreach ($plantes as $p): ?>

            <tr class="<?= $p['stock'] <= $p['seuil_alerte'] ? 'stock-critique' : '' ?>">

            <td><?= htmlspecialchars($p['nom_plante']) ?></td>
            <td><?= htmlspecialchars($p['nom_categorie']) ?></td>
            <td><?= htmlspecialchars($p['prix_vente']) ?></td>
            <td><?= htmlspecialchars($p['stock']) ?></td>
</tr>
<?php endforeach; ?>
</table>
</main>
</body>
</html>

