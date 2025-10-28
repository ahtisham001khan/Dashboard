<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Customer Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <link href="./style.css" rel="stylesheet" />
</head>

<body>
    <?php include("./include/Header.php"); ?>
    <?php include("./include/Sidebar.php"); ?>

    <main class="main-content py-3">
        <div class="container-fluid">
            <h3 class="mb-4">Customer Management</h3>

            <!-- List of Customers -->
           <div class="card border-primary shadow-sm mb-4">
    <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
        <i class="fas fa-users me-2"></i> List of Customers
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Customer ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Sample data -->
                <tr>
                    <td>#C001</td>
                    <td>Ali Raza</td>
                    <td>ali@example.com</td>
                    <td>0300-1234567</td>
                    <td>Hyderabad</td>
                    <td>
                        <a href="./Order_details.php">
                            <button class="btn btn-sm d-flex align-items-center gap-2 p-2 custom-btn">
                                <i class="fas fa-eye me-1"></i> View Orders
                            </button>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>#C002</td>
                    <td>Fatima Khan</td>
                    <td>fatima@example.com</td>
                    <td>0311-9876543</td>
                    <td>Karachi</td>
                    <td>
                        <a href="./Order_details.php">
                            <button class="btn btn-sm d-flex align-items-center gap-2 p-2 custom-btn">
                                <i class="fas fa-eye me-1"></i> View Orders
                            </button>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


            <!-- Order History (Example for selected customer) -->
            <div class="card border-info shadow-sm mb-4">
    <div class="card-header text-white d-flex align-items-center"  style="background-color: #3f51b5;">
        <i class="fas fa-history me-2"></i> Order History - <strong class="ms-1">Ali Raza</strong>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD101</td>
                    <td>2025-06-10</td>
                    <td>Rs. 2,500</td>
                    <td><span class="badge bg-success">Completed</span></td>
                </tr>
                <tr>
                    <td>#ORD102</td>
                    <td>2025-06-11</td>
                    <td>Rs. 1,200</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


            <!-- Contact Details -->
      <div class="card border-secondary shadow-sm">
    <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
        <i class="fas fa-id-card me-2"></i> Contact Details - <strong class="ms-1">Ali Raza</strong>
    </div>
    <div class="card-body">
        <div class="row gy-2">
            <div class="col-md-6">
                <p><i class="fas fa-envelope text-muted me-2"></i><strong>Email:</strong> ali@example.com</p>
            </div>
            <div class="col-md-6">
                <p><i class="fas fa-phone text-muted me-2"></i><strong>Phone:</strong> 0300-1234567</p>
            </div>
            <div class="col-md-6">
                <p><i class="fas fa-city text-muted me-2"></i><strong>City:</strong> Hyderabad</p>
            </div>
            <div class="col-md-6">
                <p><i class="fas fa-map-marker-alt text-muted me-2"></i><strong>Address:</strong> House #123, Street 4, Latifabad</p>
            </div>
        </div>
    </div>
</div>

        </div>
    </main>

    <?php include("./include/JS_Links.php"); ?>
</body>

</html>
