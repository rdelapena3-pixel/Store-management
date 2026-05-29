<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $ProductName = $_POST['ProductName'];
    $CategoryID = $_POST['CategoryID'];
    $Unit = $_POST['Unit'];
    $Price = $_POST['Price'];

    $stmt = $pdo->prepare("
        INSERT INTO products
        (
            ProductName,
            CategoryID,
            Unit,
            Price
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        $ProductName,
        $CategoryID,
        $Unit,
        $Price
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Product added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>