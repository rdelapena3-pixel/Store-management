<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $ProductID = $_POST['ProductID'];
    $ProductName = $_POST['ProductName'];
    $CategoryID = $_POST['CategoryID'];
    $Unit = $_POST['Unit'];
    $Price = $_POST['Price'];

    $stmt = $pdo->prepare("
        UPDATE products
        SET
            ProductName = ?,
            CategoryID = ?,
            Unit = ?,
            Price = ?
        WHERE ProductID = ?
    ");

    $stmt->execute([
        $ProductName,
        $CategoryID,
        $Unit,
        $Price,
        $ProductID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Product updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>