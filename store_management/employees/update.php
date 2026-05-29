<?php

include '../includes/db.php';

header('Content-Type: application/json');

try{

    $EmployeeID = $_POST['EmployeeID'];
    $LastName = $_POST['LastName'];
    $FirstName = $_POST['FirstName'];
    $BirthDate = $_POST['BirthDate'];
    $Role = $_POST['Role'];

    $stmt = $pdo->prepare("
        UPDATE employees
        SET
            LastName = ?,
            FirstName = ?,
            BirthDate = ?,
            Role = ?
        WHERE EmployeeID = ?
    ");

    $stmt->execute([
        $LastName,
        $FirstName,
        $BirthDate,
        $Role,
        $EmployeeID
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Employee updated successfully."
    ]);

}catch(PDOException $e){

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

}

?>