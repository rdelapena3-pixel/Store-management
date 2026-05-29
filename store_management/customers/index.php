<?php include '../includes/db.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Customers Management
    </title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- DataTables -->

    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
          rel="stylesheet">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SweetAlert -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#eef5ff;
            display:flex;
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
        ========================== */

        .main-content{
            margin-left:240px;
            width:100%;
            padding:35px;
        }

        .content-wrapper{
            max-width:1200px;
            margin:auto;
        }

        /* =========================
           TOP SECTION
        ========================== */

        .top-section{
            background:linear-gradient(
                135deg,
                #b9d9ff,
                #dcebff
            );
            border-radius:28px;
            padding:35px;
            margin-bottom:30px;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
        }

        .top-section h1{
            color:#3b5d87;
            font-weight:700;
            font-size:36px;
        }

        .top-section p{
            color:#5f7ea8;
            margin-top:10px;
            font-size:15px;
        }

        /* =========================
           CONTENT CARD
        ========================== */

        .content-card{
            background:white;
            border-radius:25px;
            padding:28px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
            width:95%;
            margin:auto;
        }

        /* =========================
           BUTTONS
        ========================== */

        .add-btn{
            background:#8bbcff;
            border:none;
            color:white;
            padding:12px 22px;
            border-radius:12px;
            font-weight:600;
            transition:0.3s;
        }

        .add-btn:hover{
            background:#6fa9f5;
        }

        .editBtn{
            background:#dcebff;
            color:#3b5d87;
            border:none;
            font-weight:600;
            border-radius:10px;
            padding:6px 14px;
        }

        .editBtn:hover{
            background:#c5e0ff;
        }

        .deleteBtn{
            background:#ff8b8b;
            border:none;
            color:white;
            font-weight:600;
            border-radius:10px;
            padding:6px 14px;
        }

        .deleteBtn:hover{
            background:#ff6b6b;
        }

        /* =========================
           TABLE
        ========================== */

        .table{
            border-radius:18px;
            overflow:hidden;
        }

        .table thead{
            background:#dcebff;
        }

        .table thead th{
            color:#3b5d87;
            border:none;
            text-align:center;
        }

        .table tbody tr:hover{
            background:#f5f9ff;
        }

        /* =========================
           MODAL
        ========================== */

        .modal-content{
            border:none;
            border-radius:25px;
            overflow:hidden;
        }

        .modal-header{
            background:#b9d9ff;
            color:#3b5d87;
        }

        .form-control{
            border-radius:12px;
            padding:12px;
            border:1px solid #dcebff;
        }

        .form-control:focus{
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

        .close-btn{
            border-radius:10px;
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

    <div class="content-wrapper">

        <!-- TOP -->

        <div class="top-section">

            <h1>
                👥 Customers Management
            </h1>

            <p>
                Manage your customer records in a clean and modern pastel blue dashboard.
            </p>

        </div>

        <!-- CONTENT -->

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h3 class="fw-bold"
                    style="color:#3b5d87;">

                    Customer Records

                </h3>

                <button class="add-btn"
                        id="addBtn">

                    <i class="bi bi-plus-circle"></i>

                    Add Customer

                </button>

            </div>

            <!-- TABLE -->

            <table id="customerTable"
                   class="table table-bordered table-hover align-middle">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Contact Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Country</th>
                        <th width="180">
                            Action
                        </th>

                    </tr>

                </thead>

            </table>

        </div>

    </div>

</div>

<!-- MODAL -->

<div class="modal fade"
     id="customerModal"
     tabindex="-1">

    <div class="modal-dialog">

        <form id="customerForm">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Customer Form
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="CustomerID"
                           id="CustomerID">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Customer Name
                        </label>

                        <input type="text"
                               name="CustomerName"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Contact Name
                        </label>

                        <input type="text"
                               name="ContactName"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Address
                        </label>

                        <input type="text"
                               name="Address"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            City
                        </label>

                        <input type="text"
                               name="City"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Country
                        </label>

                        <input type="text"
                               name="Country"
                               class="form-control">

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                            class="save-btn">

                        Save

                    </button>

                    <button type="button"
                            class="btn btn-secondary close-btn"
                            data-bs-dismiss="modal">

                        Close

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

let table = $('#customerTable').DataTable({

    ajax:'fetch.php',

    columns:[

        { data:'CustomerID' },
        { data:'CustomerName' },
        { data:'ContactName' },
        { data:'Address' },
        { data:'City' },
        { data:'Country' },

        {
            data:null,

            render:function(data){

                return `

                    <button class="btn btn-sm editBtn"
                            data-id="${data.CustomerID}">

                        Edit

                    </button>

                    <button class="btn btn-sm deleteBtn"
                            data-id="${data.CustomerID}">

                        Delete

                    </button>

                `;
            }
        }

    ]

});

let modal = new bootstrap.Modal(
    document.getElementById('customerModal')
);

/* ADD */

$('#addBtn').click(function(){

    $('#customerForm')[0].reset();

    $('#CustomerID').val('');

    modal.show();

});

/* INSERT + UPDATE */

$('#customerForm').submit(function(e){

    e.preventDefault();

    let formData = $(this).serialize();

    let url = $('#CustomerID').val()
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

        let customer = data[0];

        $('#CustomerID').val(customer.CustomerID);

        $('[name="CustomerName"]').val(customer.CustomerName);

        $('[name="ContactName"]').val(customer.ContactName);

        $('[name="Address"]').val(customer.Address);

        $('[name="City"]').val(customer.City);

        $('[name="Country"]').val(customer.Country);

        modal.show();

    }, 'json');

});

/* DELETE */

$(document).on('click', '.deleteBtn', function(){

    let id = $(this).data('id');

    Swal.fire({

        title:'Delete Customer?',
        text:'This action cannot be undone.',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#ff6b6b',
        cancelButtonColor:'#6c757d',
        confirmButtonText:'Delete'

    }).then((result)=>{

        if(result.isConfirmed){

            $.post('delete.php', { id:id }, function(res){

                Swal.fire({
                    icon:'success',
                    title:'Deleted',
                    text:res.message,
                    confirmButtonColor:'#8bbcff'
                });

                table.ajax.reload();

            }, 'json');

        }

    });

});

</script>

</body>
</html>