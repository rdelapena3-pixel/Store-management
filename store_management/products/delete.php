<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM products
        WHERE ProductID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "status" => "success",
        "message" => "Product deleted successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => "Cannot delete product because it is connected to orders."
    ]);

}

?>