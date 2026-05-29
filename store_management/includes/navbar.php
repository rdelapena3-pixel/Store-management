<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Store Management System</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            background:#eef5ff;
        }

        /* =========================
           SIDEBAR
        ========================== */

        .sidebar{
            width:240px;
            height:100vh;
            background:#cfe5ff;
            position:fixed;
            left:0;
            top:0;
            padding-top:20px;
            box-shadow:0 0 15px rgba(0,0,0,0.08);
            z-index:1000;
        }

        .logo{
            text-align:center;
            margin-bottom:30px;
        }

        .logo h2{
            color:#3b5d87;
            font-weight:bold;
        }

        .sidebar-menu{
            padding:0;
            list-style:none;
        }

        .sidebar-menu li{
            margin:8px 15px;
        }

        .sidebar-menu li a{
            display:block;
            padding:12px 15px;
            text-decoration:none;
            color:#3b5d87;
            border-radius:12px;
            transition:0.3s;
            font-weight:500;
        }

        .sidebar-menu li a:hover{
            background:white;
            box-shadow:0 5px 10px rgba(0,0,0,0.08);
        }

        /* =========================
           MAIN CONTENT
        ========================== */

        .main-content{
            margin-left:260px;
            padding:35px;
        }

        .content-wrapper{
            max-width:1200px;
            margin:auto;
        }

        /* =========================
           TOPBAR
        ========================== */

        .topbar{
            background:white;
            padding:18px 25px;
            border-radius:18px;
            margin-bottom:25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
        }

        .topbar h3{
            color:#3b5d87;
            margin:0;
            font-weight:600;
        }

        .topbar p{
            margin:0;
            color:gray;
            font-size:14px;
        }

        /* =========================
           CARDS
        ========================== */

        .dashboard-card{
            background:white;
            border:none;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
            transition:0.3s;
            height:100%;
        }

        .dashboard-card:hover{
            transform:translateY(-5px);
        }

        .dashboard-card h5{
            color:#6b8bb3;
            font-size:15px;
        }

        .dashboard-card h2{
            color:#3b5d87;
            font-weight:bold;
        }

        .dashboard-icon{
            font-size:40px;
            opacity:0.7;
        }

        /* =========================
           TABLE DESIGN
        ========================== */

        .table-container{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
            width:95%;
            margin:auto;
        }

        table{
            margin-bottom:0 !important;
        }

        .table thead{
            background:#dcebff;
        }

        .table thead th{
            color:#3b5d87;
            border:none;
        }

        .table tbody tr:hover{
            background:#f5f9ff;
        }

        /* =========================
           BUTTONS
        ========================== */

        .btn-blue{
            background:#8bbcff;
            color:white;
            border:none;
            border-radius:10px;
            padding:8px 18px;
        }

        .btn-blue:hover{
            background:#6fa9f5;
            color:white;
        }

    </style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <h2>StoreSys</h2>
    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="/store_management/index.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="/store_management/customers/index.php">
                👥 Customers
            </a>
        </li>

        <li>
            <a href="/store_management/categories/index.php">
                📂 Categories
            </a>
        </li>

        <li>
            <a href="/store_management/products/index.php">
                🛒 Products
            </a>
        </li>

        <li>
            <a href="/store_management/orders/index.php">
                📦 Orders
            </a>
        </li>

        
        <li>
            <a href="/store_management/orderdetails/index.php">
                📦 Order Details
            </a>
        </li>

        <li>      
            <a href="/store_management/employees/index.php">
                👨‍💼 Employees
            </a>
        </li>

        <li>
            <a href="/store_management/suppliers/index.php">
                🚚 Suppliers
            </a>
        </li>

        <li>
            <a href="../shippers/index.php">
                🚛 Shippers
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <div class="content-wrapper">