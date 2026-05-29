<?php

include '../includes/db.php';

header('Content-Type: application/json');

/* FETCH SINGLE */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM categories
        WHERE CategoryID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode($stmt->fetchAll());

}

/* FETCH ALL */

else{

    $stmt = $pdo->query("
        SELECT *
        FROM categories
        ORDER BY CategoryID DESC
    ");

    echo json_encode([
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}
?>