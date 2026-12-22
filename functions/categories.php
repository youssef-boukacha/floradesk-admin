<?php 
require_once __DIR__ . '/../config.php';
$stmt = $pdo->query("select * from categorie order by nom");

$categorie = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo $categorie[0]['nom'];

?>