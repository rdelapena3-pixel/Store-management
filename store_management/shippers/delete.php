<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM shippers
        WHERE ShipperID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "status" => "success",
        "message" => "Shipper deleted successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => "Cannot delete shipper because it is connected to orders."
    ]);

}

?>