<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $CustomerID   = $_POST['CustomerID'];
    $CustomerName = $_POST['CustomerName'];
    $ContactName  = $_POST['ContactName'];
    $Address      = $_POST['Address'];
    $City         = $_POST['City'];
    $Country      = $_POST['Country'];

    $stmt = $pdo->prepare("
        UPDATE customers
        SET

            CustomerName = ?,
            ContactName  = ?,
            Address      = ?,
            City         = ?,
            Country      = ?

        WHERE CustomerID = ?
    ");

    $stmt->execute([
        $CustomerName,
        $ContactName,
        $Address,
        $City,
        $Country,
        $CustomerID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Customer updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>