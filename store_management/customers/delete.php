<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $id = $_POST['id'];

    /*
    |--------------------------------------------------------------------------
    | CHECK IF CUSTOMER HAS ORDERS
    |--------------------------------------------------------------------------
    */

    $check = $pdo->prepare("
        SELECT COUNT(*) 
        FROM orders
        WHERE CustomerID = ?
    ");

    $check->execute([$id]);

    $totalOrders = $check->fetchColumn();

    if($totalOrders > 0){

        echo json_encode([
            "status" => "error",
            "message" => "Cannot delete customer because it has existing orders."
        ]);

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE CUSTOMER
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        DELETE FROM customers
        WHERE CustomerID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "status" => "success",
        "message" => "Customer deleted successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>