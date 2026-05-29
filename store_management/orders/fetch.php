<?php

include '../includes/db.php';

header('Content-Type: application/json');

/* FETCH SINGLE */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT 
            orders.*,
            customers.CustomerName,
            CONCAT(employees.FirstName,' ',employees.LastName) 
            AS EmployeeName,
            shippers.ShipperName
        FROM orders

        INNER JOIN customers
        ON orders.CustomerID = customers.CustomerID

        INNER JOIN employees
        ON orders.EmployeeID = employees.EmployeeID

        INNER JOIN shippers
        ON orders.ShipperID = shippers.ShipperID

        WHERE OrderID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );

}

/* FETCH ALL */

else{

    $stmt = $pdo->query("
        SELECT 
            orders.*,
            customers.CustomerName,
            CONCAT(employees.FirstName,' ',employees.LastName)
            AS EmployeeName,
            shippers.ShipperName

        FROM orders

        INNER JOIN customers
        ON orders.CustomerID = customers.CustomerID

        INNER JOIN employees
        ON orders.EmployeeID = employees.EmployeeID

        INNER JOIN shippers
        ON orders.ShipperID = shippers.ShipperID

        ORDER BY OrderID DESC
    ");

    echo json_encode([
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}

?>