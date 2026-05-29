<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $SupplierName = $_POST['SupplierName'];
    $ContactName = $_POST['ContactName'];
    $Address = $_POST['Address'];
    $City = $_POST['City'];
    $Country = $_POST['Country'];
    $Phone = $_POST['Phone'];

    $stmt = $pdo->prepare("
        INSERT INTO suppliers
        (
            SupplierName,
            ContactName,
            Address,
            City,
            Country,
            Phone
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        $SupplierName,
        $ContactName,
        $Address,
        $City,
        $Country,
        $Phone
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Supplier added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>