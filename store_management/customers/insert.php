<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $CustomerName = $_POST['CustomerName'];
    $ContactName  = $_POST['ContactName'];
    $Address      = $_POST['Address'];
    $City         = $_POST['City'];
    $Country      = $_POST['Country'];

    $stmt = $pdo->prepare("
        INSERT INTO customers
        (
            CustomerName,
            ContactName,
            Address,
            City,
            Country
        )
        VALUES
        (
            ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $CustomerName,
        $ContactName,
        $Address,
        $City,
        $Country
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Customer added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>