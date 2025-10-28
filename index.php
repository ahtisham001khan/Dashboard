<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Enhanced Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="./style.css" rel="stylesheet" />
</head>

<body>
    <!-- Header -->
    <?php include("./include/Header.php"); ?>

    <!-- Sidebar -->
    <?php include("./include/Sidebar.php"); ?>

    <!-- Main Content -->
    <main class="main-content py-3">
        <div class="container-fluid">

            <!-- Stats Cards -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card text-white h-100" style="background-color: rgb(63, 81, 181);">
                        <div class="card-body position-relative">
                            <h5 class="card-title">103</h5>
                            <p class="card-text">Campaigns</p>
                            <i class="fas fa-tags fa-lg position-absolute top-0 end-0 m-3 opacity-25"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card text-white h-100" style="background-color: rgb(156, 39, 176);">
                        <div class="card-body position-relative">
                            <h5 class="card-title">230</h5>
                            <p class="card-text">Customers</p>
                            <i class="fas fa-phone fa-lg position-absolute top-0 end-0 m-3 opacity-25"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card text-white h-100" style="background-color: rgb(244, 67, 54);">
                        <div class="card-body position-relative">
                            <h5 class="card-title">323</h5>
                            <p class="card-text">Queries</p>
                            <i class="fas fa-bell fa-lg position-absolute top-0 end-0 m-3 opacity-25"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card text-white h-100" style="background-color: rgb(255, 215, 64);">
                        <div class="card-body position-relative">
                            <h5 class="card-title">870</h5>
                            <p class="card-text">Opens</p>
                            <i class="fas fa-envelope fa-lg position-absolute top-0 end-0 m-3 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Area -->
            <div class="row g-3 mb-3">
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card h-100">
                        <div class="card-header bg-transparent border-0 py-2 d-flex justify-content-between align-items-center">
                            <span>Revenue</span>
                            <select id="revenueFilter" class="px-2 py-1 border border-1 rounded-2" style="border-color:rgba(0, 0, 0, 0.175) !important;">
                                <option value="daily">Daily</option>
                                <option value="monthly" selected>Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                        </div>

                        <div class="card-body">
                            <canvas id="revenueChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card h-100">
                        <div class="card-header bg-transparent border-0 py-2">Yearly Sales</div>
                        <div class="card-body">
                            <canvas id="salesChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12 mx-auto">
                    <div class="card h-100">
                        <div class="card-header bg-transparent border-0 py-2">Sales Report</div>
                        <div class="card-body">
                            <canvas id="bubbleChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Table and Newsfeed -->
            <div class="row g-3">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table ">
                            <thead>
                                <tr>
                                    <th>Project</th>
                                    <th>Due Date</th>
                                    <th>Current Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>UI Prototyping</td>
                                    <td>January 23</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 67%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Design</td>
                                    <td>February 2</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 87%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Development</td>
                                    <td>March 30</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 54%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Testing and Delivery</td>
                                    <td>April 12</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 34%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Ongoing Maintenance</td>
                                    <td>May 28</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 56%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Extensive Review</td>
                                    <td>December 3</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 56%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Extensive Testing</td>
                                    <td>December 25</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: 56%"></div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <div class="row g-3 mt-2">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">Low Stock Alerts</div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Product A <span class="badge bg-danger">2 left</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Product B <span class="badge bg-warning text-dark">5 left</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Product C <span class="badge bg-danger">1 left</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">Pending Orders</div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Order #1023 <span class="badge bg-primary">Pending</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Order #1024 <span class="badge bg-primary">Pending</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Order #1025 <span class="badge bg-primary">Pending</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- JS Links -->
    <?php include("./include/JS_Links.php"); ?>
</body>

</html>