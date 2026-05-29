<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM categories
        WHERE CategoryID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "status" => "success",
        "message" => "Category deleted successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => "Cannot delete category because it is connected to products."
    ]);

}
?>