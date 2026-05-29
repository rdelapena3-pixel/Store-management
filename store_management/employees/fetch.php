<?php

include '../includes/db.php';

header('Content-Type: application/json');

/* FETCH SINGLE */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM employees
        WHERE EmployeeID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );

}

/* FETCH ALL */

else{

    $stmt = $pdo->query("
        SELECT *
        FROM employees
        ORDER BY EmployeeID DESC
    ");

    echo json_encode([
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}

?>