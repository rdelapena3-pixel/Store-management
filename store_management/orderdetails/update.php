<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $OrderDetailID = $_POST['OrderDetailID'];
    $OrderID = $_POST['OrderID'];
    $ProductID = $_POST['ProductID'];
    $Quantity = $_POST['Quantity'];

    $stmt = $pdo->prepare("
        UPDATE orderdetails
        SET
            OrderID = ?,
            ProductID = ?,
            Quantity = ?
        WHERE OrderDetailID = ?
    ");

    $stmt->execute([
        $OrderID,
        $ProductID,
        $Quantity,
        $OrderDetailID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Order detail updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>