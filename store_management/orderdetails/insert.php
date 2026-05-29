<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $OrderID = $_POST['OrderID'];
    $ProductID = $_POST['ProductID'];
    $Quantity = $_POST['Quantity'];

    $stmt = $pdo->prepare("
        INSERT INTO orderdetails
        (
            OrderID,
            ProductID,
            Quantity
        )
        VALUES
        (
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        $OrderID,
        $ProductID,
        $Quantity
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Order detail added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>