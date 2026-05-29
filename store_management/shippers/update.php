<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $ShipperID = $_POST['ShipperID'];

    $ShipperName = $_POST['ShipperName'];

    $Phone = $_POST['Phone'];

    $stmt = $pdo->prepare("
        UPDATE shippers
        SET
            ShipperName = ?,
            Phone = ?
        WHERE ShipperID = ?
    ");

    $stmt->execute([
        $ShipperName,
        $Phone,
        $ShipperID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Shipper updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>