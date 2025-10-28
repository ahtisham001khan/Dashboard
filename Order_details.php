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
    <div class="card border-0 shadow-sm rounded mb-4">
  <div class="card-header text-white fw-semibold" style="background-color: #3f51b5;">
    <i class="fas fa-box me-2"></i> Order Details
  </div>

  <div class="card-body" style="background-color: #f8f9fc;">
    <!-- Customer Info -->
    <div class="mb-4">
      <h6 class="fw-bold border-bottom pb-2 mb-3">👤 Customer Information</h6>
      <div class="row">
        <div class="col-md-6 mb-2">
          <div class="p-2 bg-white rounded shadow-sm">
            <strong>Name:</strong> Ahsan Ali
          </div>
        </div>
        <div class="col-md-6 mb-2">
          <div class="p-2 bg-white rounded shadow-sm">
            <strong>Contact:</strong> +92 300 1234567
          </div>
        </div>
      </div>
    </div>

    <!-- Order Items -->
    <div class="mb-4">
      <h6 class="fw-bold border-bottom pb-2 mb-3">🛒 Order Items</h6>
      <div class="table-responsive">
        <table class="table table-hover table-bordered mb-0 bg-white">
          <thead class="table-light">
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Price (PKR)</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Smartphone X</td>
              <td>1</td>
              <td>170,000</td>
              <td>170,000</td>
            </tr>
            <tr>
              <td>Wireless Earbuds</td>
              <td>2</td>
              <td>33,750</td>
              <td>67,500</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Summary -->
    <div class="mb-4">
      <h6 class="fw-bold border-bottom pb-2 mb-3">📦 Order Summary</h6>
      <div class="row">
        <div class="col-md-6">
          <ul class="list-group list-group-flush bg-white rounded shadow-sm p-3">
            <li class="list-group-item border-0 px-0"><strong>Total Amount:</strong> Rs. 237,500</li>
            <li class="list-group-item border-0 px-0"><strong>Payment Method:</strong> JazzCash</li>
            <li class="list-group-item border-0 px-0"><strong>Payment Status:</strong> <span class="badge bg-success">Paid</span></li>
          </ul>
        </div>
        <div class="col-md-6">
          <ul class="list-group list-group-flush bg-white rounded shadow-sm p-3">
            <li class="list-group-item border-0 px-0"><strong>Order Status:</strong> <span class="badge bg-warning text-dark">Shipped</span></li>
            <li class="list-group-item border-0 px-0"><strong>Date & Time:</strong> 2025-06-16 | 03:30 PM</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Action Buttons -->
    <div class="d-flex gap-2 justify-content-end mt-3">
      <button class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-file-download me-1"></i> Invoice
      </button>
      <button class="btn btn-sm btn-outline-danger">
        <i class="fas fa-trash-alt me-1"></i> Cancel
      </button>
      <button class="btn btn-sm btn-primary">
        <i class="fas fa-pen me-1"></i> Edit
      </button>
    </div>
  </div>
</div>
    </main>

    <!-- JS Links -->
    <?php include("./include/JS_Links.php"); ?>
</body>

</html>