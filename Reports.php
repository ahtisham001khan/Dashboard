<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Analytics & Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <link href="./style.css" rel="stylesheet" />
</head>

<body>
    <?php include("./include/Header.php"); ?>
    <?php include("./include/Sidebar.php"); ?>

    <main class="main-content py-3">
        <div class="container-fluid">
            <h3 class="mb-4">Analytics & Reports</h3>

            <!-- Sales Reports -->
            <div class="card border-primary shadow-sm mb-4">
                <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
                    <i class="fas fa-chart-line me-2"></i> Sales Reports (Daily, Monthly, Custom Range)
                </div>
                <div class="card-body">
                    <form class="row g-3 mb-3">
                        <div class="col-md-3">
                            <input type="date" class="form-control" name="from_date" placeholder="From Date">
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" name="to_date" placeholder="To Date">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="report_type">
                                <option value="daily">Daily</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i> Generate</button>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Total Orders</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2025-06-10</td>
                                    <td>12</td>
                                    <td>Rs. 25,400</td>
                                </tr>
                                <td>2025-06-11</td>
                                <td>9</td>
                                <td>Rs. 18,750</td>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Product-wise Sales -->
            <div class="card border-primary shadow-sm mb-4">
                <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
                    <i class="fas fa-boxes-stacked me-2"></i> Product-wise Sales
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Units Sold</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Smartphone X</td>
                                <td>34</td>
                                <td>Rs. 170,000</td>
                            </tr>
                            <tr>
                                <td>Wireless Earbuds</td>
                                <td>45</td>
                                <td>Rs. 67,500</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Revenue Breakdown -->
            <div class="card border-primary shadow-sm mb-4">
                <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
                    <i class="fas fa-coins me-2"></i> Revenue Breakdown (COD, Credit, etc.)
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Payment Method</th>
                                <th>Orders</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Cash on Delivery (COD)</td>
                                <td>25</td>
                                <td>Rs. 85,000</td>
                            </tr>
                            <tr>
                                <td>Credit Card</td>
                                <td>15</td>
                                <td>Rs. 62,500</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <?php include("./include/JS_Links.php"); ?>
</body>

</html>
