<?php

include '../includes/db.php';

header('Content-Type: application/json');

/* FETCH SINGLE */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT 
            orderdetails.*,
            products.ProductName
        FROM orderdetails

        INNER JOIN products
        ON orderdetails.ProductID = products.ProductID

        WHERE OrderDetailID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );

}

/* FETCH ALL */

else{

    $stmt = $pdo->query("
        SELECT 
            orderdetails.*,
            products.ProductName
        FROM orderdetails

        INNER JOIN products
        ON orderdetails.ProductID = products.ProductID

        ORDER BY OrderDetailID DESC
    ");

    echo json_encode([
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}

?>