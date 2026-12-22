
<?php

$host = "floradesk-db";
$dbname = "floradesk";
$username = "root";
$password = "root";


try {
    $pdo = new pdo ("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection established successfully...";
}

catch(PDOException $e){

        echo "Connection failed: " . $e->getMessage();

}
?>
