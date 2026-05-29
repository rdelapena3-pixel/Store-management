<?php

include '../includes/db.php';

header('Content-Type: application/json');

/* FETCH SINGLE PRODUCT */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT 
            products.*,
            categories.CategoryName
        FROM products
        INNER JOIN categories
        ON products.CategoryID = categories.CategoryID
        WHERE ProductID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

}

/* FETCH ALL PRODUCTS */

else{

    $stmt = $pdo->query("
        SELECT 
            products.*,
            categories.CategoryName
        FROM products
        INNER JOIN categories
        ON products.CategoryID = categories.CategoryID
        ORDER BY ProductID DESC
    ");

    echo json_encode([
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}

?>