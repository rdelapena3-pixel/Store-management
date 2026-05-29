<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $CategoryName = $_POST['CategoryName'];
    $Description = $_POST['Description'];

    $stmt = $pdo->prepare("
        INSERT INTO categories
        (
            CategoryName,
            Description
        )
        VALUES
        (
            ?,
            ?
        )
    ");

    $stmt->execute([
        $CategoryName,
        $Description
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Category added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}
?>