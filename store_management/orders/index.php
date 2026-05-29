<!-- orders/index.php -->

<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Orders Management
    </title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- DataTables -->

    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SweetAlert -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    display:flex;
    background:#eef5ff;
    font-family:'Poppins', sans-serif;
}

/* =========================
   SIDEBAR
========================= */

 .sidebar{
            width:240px;
            height:100vh;
            background:#cfe5ff;
            position:fixed;
            left:0;
            top:0;
            padding-top:25px;
            box-shadow:0 0 15px rgba(0,0,0,0.08);
        }

        .logo{
            text-align:center;
            margin-bottom:35px;
        }

        .logo h2{
            color:#3b5d87;
            font-weight:700;
        }

        .sidebar ul{
            list-style:none;
            padding:0;
        }

        .sidebar ul li{
            margin:8px 15px;
        }

        .sidebar ul li a{
            display:block;
            padding:14px 18px;
            border-radius:14px;
            text-decoration:none;
            color:#3b5d87;
            font-weight:500;
            transition:0.3s;
        }

        .sidebar ul li a:hover{
            background:white;
            box-shadow:0 5px 12px rgba(0,0,0,0.06);
        }
/* =========================
   MAIN CONTENT
========================= */

.main-content{
    margin-left:250px;
    width:100%;
    padding:35px;
}

/* =========================
   HEADER
========================= */

.top-section{
    background:linear-gradient(
        135deg,
        #cfe5ff,
        #e8f2ff
    );
    border-radius:25px;
    padding:35px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.top-section h1{
    color:#3b5d87;
    font-size:38px;
    font-weight:700;
}

.top-section p{
    color:#5f7ea8;
    margin-top:10px;
}

/* =========================
   CARD
========================= */

.content-card{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

/* =========================
   BUTTONS
========================= */

.add-btn{
    background:#8bbcff;
    border:none;
    color:white;
    padding:12px 20px;
    border-radius:12px;
    font-weight:600;
}

.add-btn:hover{
    background:#6fa9f5;
}

.editBtn{
    background:#dcebff;
    border:none;
    color:#3b5d87;
    font-weight:600;
}

.editBtn:hover{
    background:#cfe5ff;
}

.deleteBtn{
    background:#dc3545;
    border:none;
}

.deleteBtn:hover{
    background:#bb2d3b;
}

/* =========================
   TABLE
========================= */

.table{
    border-radius:15px;
    overflow:hidden;
}

.table thead{
    background:#8bbcff;
    color:white;
}

.table tbody tr:hover{
    background:#f5f9ff;
}

/* =========================
   MODAL
========================= */

.modal-content{
    border:none;
    border-radius:25px;
    overflow:hidden;
}

.modal-header{
    background:#8bbcff;
    color:white;
}

.form-control,
.form-select{
    border-radius:12px;
    padding:12px;
}

.form-control:focus,
.form-select:focus{
    border-color:#8bbcff;
    box-shadow:none;
}

.save-btn{
    background:#8bbcff;
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
}

.save-btn:hover{
    background:#6fa9f5;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <h2>StoreSys</h2>
    </div>

    <ul>

        <li>
            <a href="../index.php">
                🏠 Dashboard
            </a>
        </li>

        <li>
            <a href="../customers/index.php">
                👥 Customers
            </a>
        </li>

        <li>
            <a href="../categories/index.php">
                📂 Categories
            </a>
        </li>

        <li>
            <a href="../products/index.php">
                🛒 Products
            </a>
        </li>

        <li>
            <a href="../orders/index.php">
                📦 Orders
            </a>
        </li>

        <li>
            <a href="/store_management/orderdetails/index.php">
                📦 Order Details
            </a>
        </li>

        <li>
            <a href="../employees/index.php">
                👨‍💼 Employees
            </a>
        </li>

        <li>
            <a href="../suppliers/index.php">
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

<!-- MAIN CONTENT -->

<div class="main-content">

    <!-- HEADER -->

    <div class="top-section">

        <h1>
            📦 Orders Management
        </h1>

        <p>
            Manage store orders using a modern pastel blue dashboard.
        </p>

    </div>

    <!-- CONTENT CARD -->

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold"
                style="color:#3b5d87;">

                Order Records

            </h3>

            <button class="add-btn"
                    id="addBtn">

                + Add Order

            </button>

        </div>

        <!-- TABLE -->

        <table id="orderTable"
               class="table table-bordered table-striped align-middle">

            <thead class="text-center">

                <tr>

                    <th>ID</th>
                    <th>Customer</th>
                    <th>Employee</th>
                    <th>Shipper</th>
                    <th>Order Date</th>
                    <th width="180">Action</th>

                </tr>

            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade"
     id="orderModal"
     tabindex="-1">

    <div class="modal-dialog">

        <form id="orderForm">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Order Form
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="OrderID"
                           id="OrderID">

                    <!-- CUSTOMER -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Customer
                        </label>

                        <select name="CustomerID"
                                class="form-select"
                                required>

                            <option value="">
                                Select Customer
                            </option>

                            <?php

                            $customers = $pdo->query("
                                SELECT *
                                FROM customers
                                ORDER BY CustomerName ASC
                            ");

                            foreach($customers as $customer){

                            ?>

                                <option value="<?= $customer['CustomerID']; ?>">

                                    <?= $customer['CustomerName']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- EMPLOYEE -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Employee
                        </label>

                        <select name="EmployeeID"
                                class="form-select"
                                required>

                            <option value="">
                                Select Employee
                            </option>

                            <?php

                            $employees = $pdo->query("
                                SELECT *
                                FROM employees
                                ORDER BY FirstName ASC
                            ");

                            foreach($employees as $employee){

                            ?>

                                <option value="<?= $employee['EmployeeID']; ?>">

                                    <?= $employee['FirstName']; ?>
                                    <?= $employee['LastName']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- SHIPPER -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Shipper
                        </label>

                        <select name="ShipperID"
                                class="form-select"
                                required>

                            <option value="">
                                Select Shipper
                            </option>

                            <?php

                            $shippers = $pdo->query("
                                SELECT *
                                FROM shippers
                                ORDER BY ShipperName ASC
                            ");

                            foreach($shippers as $shipper){

                            ?>

                                <option value="<?= $shipper['ShipperID']; ?>">

                                    <?= $shipper['ShipperName']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- ORDER DATE -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Order Date
                        </label>

                        <input type="datetime-local"
                               name="OrderDate"
                               class="form-control"
                               required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                            class="save-btn">

                        Save

                    </button>

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Close

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

let table = $('#orderTable').DataTable({

    ajax: 'fetch.php',

    columns: [

        { data: 'OrderID' },
        { data: 'CustomerName' },
        { data: 'EmployeeName' },
        { data: 'ShipperName' },
        { data: 'OrderDate' },

        {
            data:null,

            render:function(data){

                return `
                
                    <button class="btn btn-sm editBtn"
                            data-id="${data.OrderID}">
                        Edit
                    </button>

                    <button class="btn btn-sm deleteBtn text-white"
                            data-id="${data.OrderID}">
                        Delete
                    </button>

                `;
            }
        }

    ]

});

/* MODAL */

let modal = new bootstrap.Modal(
    document.getElementById('orderModal')
);

/* ADD */

$('#addBtn').click(function(){

    $('#orderForm')[0].reset();

    $('#OrderID').val('');

    modal.show();

});

/* INSERT + UPDATE */

$('#orderForm').submit(function(e){

    e.preventDefault();

    let formData = $(this).serialize();

    let url = $('#OrderID').val()
        ? 'update.php'
        : 'insert.php';

    $.post(url, formData, function(response){

        modal.hide();

        table.ajax.reload();

        Swal.fire({
            icon:'success',
            title:'Success',
            text:response.message,
            confirmButtonColor:'#8bbcff'
        });

    }, 'json');

});

/* EDIT */

$(document).on('click', '.editBtn', function(){

    let id = $(this).data('id');

    $.get('fetch.php', { id:id }, function(data){

        let order = data[0];

        $('#OrderID').val(order.OrderID);

        $('[name="CustomerID"]').val(order.CustomerID);

        $('[name="EmployeeID"]').val(order.EmployeeID);

        $('[name="ShipperID"]').val(order.ShipperID);

        $('[name="OrderDate"]').val(order.OrderDate);

        modal.show();

    }, 'json');

});

/* DELETE */

$(document).on('click', '.deleteBtn', function(){

    let id = $(this).data('id');

    Swal.fire({

        title:'Delete order?',
        text:'This action cannot be undone.',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#dc3545',
        cancelButtonColor:'#6c757d',
        confirmButtonText:'Delete'

    }).then((result)=>{

        if(result.isConfirmed){

            $.ajax({

                url:'delete.php',
                type:'POST',
                data:{ id:id },
                dataType:'json',

                success:function(res){

                    Swal.fire({
                        icon:'success',
                        title:'Deleted',
                        text:res.message,
                        confirmButtonColor:'#8bbcff'
                    });

                    table.ajax.reload();

                }

            });

        }

    });

});

</script>

</body>
</html>