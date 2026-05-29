<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $OrderID = $_POST['OrderID'];
    $CustomerID = $_POST['CustomerID'];
    $EmployeeID = $_POST['EmployeeID'];
    $ShipperID = $_POST['ShipperID'];
    $OrderDate = $_POST['OrderDate'];

    $stmt = $pdo->prepare("
        UPDATE orders
        SET
            CustomerID = ?,
            EmployeeID = ?,
            ShipperID = ?,
            OrderDate = ?
        WHERE OrderID = ?
    ");

    $stmt->execute([
        $CustomerID,
        $EmployeeID,
        $ShipperID,
        $OrderDate,
        $OrderID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Order updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>