<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $CategoryID = $_POST['CategoryID'];
    $CategoryName = $_POST['CategoryName'];
    $Description = $_POST['Description'];

    $stmt = $pdo->prepare("
        UPDATE categories
        SET
            CategoryName = ?,
            Description = ?
        WHERE CategoryID = ?
    ");

    $stmt->execute([
        $CategoryName,
        $Description,
        $CategoryID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Category updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}
?>