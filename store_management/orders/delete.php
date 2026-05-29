<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM orders
        WHERE OrderID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "status" => "success",
        "message" => "Order deleted successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => "Cannot delete order because it is connected to order details."
    ]);

}

?>