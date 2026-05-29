<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM suppliers
        WHERE SupplierID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "status" => "success",
        "message" => "Supplier deleted successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => "Cannot delete supplier because it is connected to products."
    ]);

}

?>