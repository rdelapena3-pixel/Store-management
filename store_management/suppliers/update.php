<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $SupplierID = $_POST['SupplierID'];

    $SupplierName = $_POST['SupplierName'];

    $ContactName = $_POST['ContactName'];

    $Address = $_POST['Address'];

    $City = $_POST['City'];

    $Country = $_POST['Country'];

    $Phone = $_POST['Phone'];

    $stmt = $pdo->prepare("
        UPDATE suppliers
        SET
            SupplierName = ?,
            ContactName = ?,
            Address = ?,
            City = ?,
            Country = ?,
            Phone = ?
        WHERE SupplierID = ?
    ");

    $stmt->execute([
        $SupplierName,
        $ContactName,
        $Address,
        $City,
        $Country,
        $Phone,
        $SupplierID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Supplier updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>