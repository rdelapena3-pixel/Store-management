<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $LastName = $_POST['LastName'];
    $FirstName = $_POST['FirstName'];
    $BirthDate = $_POST['BirthDate'];
    $Role = $_POST['Role'];

    $stmt = $pdo->prepare("
        INSERT INTO employees
        (
            LastName,
            FirstName,
            BirthDate,
            Role
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        $LastName,
        $FirstName,
        $BirthDate,
        $Role
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Employee added successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>