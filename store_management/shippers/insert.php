<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $ShipperName = $_POST['ShipperName'];

    $Phone = $_POST['Phone'];

    $stmt = $pdo->prepare("
        INSERT INTO shippers
        (
            ShipperName,
            Phone
        )
        VALUES
        (
            ?,
            ?
        )
    ");

    $stmt->execute([
        $ShipperName,
        $Phone
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Shipper added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>