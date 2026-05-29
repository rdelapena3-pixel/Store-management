<!-- orderdetails/index.php -->

<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Order Details Management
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

/* SIDEBAR */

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

/* MAIN */

.main-content{
    margin-left:250px;
    width:100%;
    padding:35px;
}

/* HEADER */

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

/* CARD */

.content-card{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

/* BUTTONS */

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

/* TABLE */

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

/* MODAL */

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
<!-- MAIN -->

<div class="main-content">

    <!-- HEADER -->

    <div class="top-section">

        <h1>
            📄 Order Details Management
        </h1>

        <p>
            Manage ordered products and quantities in the system.
        </p>

    </div>

    <!-- CARD -->

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold"
                style="color:#3b5d87;">

                Order Detail Records

            </h3>

            <button class="add-btn"
                    id="addBtn">

                + Add Order Detail

            </button>

        </div>

        <!-- TABLE -->

        <table id="orderDetailTable"
               class="table table-bordered table-striped align-middle">

            <thead class="text-center">

                <tr>

                    <th>ID</th>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th width="180">Action</th>

                </tr>

            </thead>

        </table>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade"
     id="orderDetailModal"
     tabindex="-1">

    <div class="modal-dialog">

        <form id="orderDetailForm">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Order Detail Form
                    </h5>

                    <button type="button"
                            class="btn-close btn-close-white"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="OrderDetailID"
                           id="OrderDetailID">

                    <!-- ORDER -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Order
                        </label>

                        <select name="OrderID"
                                class="form-select"
                                required>

                            <option value="">
                                Select Order
                            </option>

                            <?php

                            $orders = $pdo->query("
                                SELECT *
                                FROM orders
                                ORDER BY OrderID DESC
                            ");

                            foreach($orders as $order){

                            ?>

                                <option value="<?= $order['OrderID']; ?>">

                                    Order #<?= $order['OrderID']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- PRODUCT -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Product
                        </label>

                        <select name="ProductID"
                                class="form-select"
                                required>

                            <option value="">
                                Select Product
                            </option>

                            <?php

                            $products = $pdo->query("
                                SELECT *
                                FROM products
                                ORDER BY ProductName ASC
                            ");

                            foreach($products as $product){

                            ?>

                                <option value="<?= $product['ProductID']; ?>">

                                    <?= $product['ProductName']; ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- QUANTITY -->

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Quantity
                        </label>

                        <input type="number"
                               name="Quantity"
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

let table = $('#orderDetailTable').DataTable({

    ajax:'fetch.php',

    columns:[

        { data:'OrderDetailID' },
        { data:'OrderID' },
        { data:'ProductName' },
        { data:'Quantity' },

        {
            data:null,

            render:function(data){

                return `

                    <button class="btn btn-sm editBtn"
                            data-id="${data.OrderDetailID}">
                        Edit
                    </button>

                    <button class="btn btn-sm deleteBtn text-white"
                            data-id="${data.OrderDetailID}">
                        Delete
                    </button>

                `;
            }
        }

    ]

});

/* MODAL */

let modal = new bootstrap.Modal(
    document.getElementById('orderDetailModal')
);

/* ADD */

$('#addBtn').click(function(){

    $('#orderDetailForm')[0].reset();

    $('#OrderDetailID').val('');

    modal.show();

});

/* INSERT + UPDATE */

$('#orderDetailForm').submit(function(e){

    e.preventDefault();

    let formData = $(this).serialize();

    let url = $('#OrderDetailID').val()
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

        let detail = data[0];

        $('#OrderDetailID').val(detail.OrderDetailID);

        $('[name="OrderID"]').val(detail.OrderID);

        $('[name="ProductID"]').val(detail.ProductID);

        $('[name="Quantity"]').val(detail.Quantity);

        modal.show();

    }, 'json');

});

/* DELETE */

$(document).on('click', '.deleteBtn', function(){

    let id = $(this).data('id');

    Swal.fire({

        title:'Delete order detail?',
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