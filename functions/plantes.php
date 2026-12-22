<?php
require_once  __DIR__ . '/../config.php';

$stmt= $pdo->query("select plante.nom AS nom_plante, categorie.nom  AS nom_categorie 
 from plante join categorie
 plante.seuil_alerte
 on plante.categorie_id = categorie.id
  order by plante.nom ");
  $plante = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
  foreach ($plante as $p): ?>

  <h3><?= htmlspecialchars($p['nom_plante'])?> </h3>
  


   