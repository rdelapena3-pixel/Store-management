<?php

include '../includes/db.php';

header('Content-Type: application/json');

/*
|--------------------------------------------------------------------------
| FETCH SINGLE CUSTOMER
|--------------------------------------------------------------------------
*/

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT * FROM customers
        WHERE CustomerID = ?
    ");

    $stmt->execute([$id]);

    $customer = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($customer);

    exit;
}

/*
|--------------------------------------------------------------------------
| FETCH ALL CUSTOMERS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT * FROM customers
    ORDER BY CustomerID DESC
");

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "data" => $customers
]);

?>