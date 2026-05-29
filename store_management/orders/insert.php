<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $CustomerID = $_POST['CustomerID'];
    $EmployeeID = $_POST['EmployeeID'];
    $ShipperID = $_POST['ShipperID'];
    $OrderDate = $_POST['OrderDate'];

    $stmt = $pdo->prepare("
        INSERT INTO orders
        (
            CustomerID,
            EmployeeID,
            ShipperID,
            OrderDate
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
        $CustomerID,
        $EmployeeID,
        $ShipperID,
        $OrderDate
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Order added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>