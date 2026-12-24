
<?php

require_once __DIR__ . '/../config.php';

function getAllPlantes() {
    global $pdo;

    $stmt = $pdo->query("
        SELECT
            plante.nom AS nom_plante,
            categorie.nom AS nom_categorie,
            plante.prix_vente,
            plante.stock,
            plante.seuil_alerte
        FROM plante
        JOIN categorie
            ON plante.categorie_id = categorie.id
        ORDER BY plante.nom ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function planteById ($id){
global $pdo; 
$stmt = $pdo->prepare (
  'SELECT * FROM plante WHERE id = ?'
   );

  $stmt->execute([$id]);

return $stmt->fetch(PDO::FETCH_ASSOC);

  }

   