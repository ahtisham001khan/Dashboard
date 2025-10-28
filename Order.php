<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Orders Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
  <link href="./style.css" rel="stylesheet" />

</head>

<body>
  <?php include("./include/Header.php"); ?>
  <?php include("./include/Sidebar.php"); ?>

  <main class="main-content py-3">
    <div class="container-fluid px-2">
      <div class="row align-items-center mb-3 g-2">
        <div class="col-12 col-md-6">
          <h4 class="mb-0 text-center text-md-start">Orders Management</h4>
        </div>
        <div class="col-12 col-md-6">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-light">
              <i class="fa-solid fa-magnifying-glass"></i>
            </span>
            <input type="text" id="searchInput" class="form-control" placeholder="Search by name..." />
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered align-middle text-nowrap">
          <thead class="table-light">
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Date</th>
              <th>Total</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="ordersBody">
            <tr>
              <td>1001</td>
              <td>Ali</td>
              <td>2025-06-11</td>
              <td>Rs. 1200</td>
              <td>
                <select class="form-select form-select-md mx-auto" style="width:200px;">
                  <option selected>Pending</option>
                  <option>Shipped</option>
                  <option>Delivered</option>
                  <option>Cancelled</option>
                </select>
              </td>
              <td>
                <a href="./Order_details.php">
                  <button class="btn btn-sm d-flex align-items-center gap-2 p-2 custom-btn" onclick="location.href='OrderDetails.php?id=1001'">
                    <i class="fas fa-eye"></i> <span>View Order</span>
                  </button>
                </a>
              </td>
            </tr>
            <tr>
              <td>1002</td>
              <td>Sara</td>
              <td>2025-06-10</td>
              <td>Rs. 2200</td>
              <td>
                <select class="form-select form-select-md mx-auto" style="width:200px;">
                  <option>Pending</option>
                  <option selected>Shipped</option>
                  <option>Delivered</option>
                  <option>Cancelled</option>
                </select>
              </td>
              <td>
                <a href="./Order_details.php">
                  <button class="btn btn-sm d-flex align-items-center gap-2 p-2 custom-btn" onclick="location.href='OrderDetails.php?id=1002'">
                    <i class="fas fa-eye"></i> <span>View Order</span>
                  </button>
                </a>
              </td>
            </tr>
            <tr>
              <td>1003</td>
              <td>Ahmed</td>
              <td>2025-06-09</td>
              <td>Rs. 3000</td>
              <td>
                <select class="form-select form-select-md mx-auto" style="width:200px;">
                  <option>Pending</option>
                  <option>Shipped</option>
                  <option selected>Delivered</option>
                  <option>Cancelled</option>
                </select>
              </td>
              <td>
                <a href="./Order_details.php">
                  <button class="btn btn-sm d-flex align-items-center gap-2 p-2 custom-btn" onclick="location.href='OrderDetails.php?id=1003'">
                    <i class="fas fa-eye"></i> <span>View Order</span>
                  </button>
                </a>
              </td>
            </tr>
            <tr>
              <td>1004</td>
              <td>Fatima</td>
              <td>2025-06-08</td>
              <td>Rs. 4000</td>
              <td>
                <select class="form-select form-select-md mx-auto" style="width:200px;">
                  <option>Pending</option>
                  <option>Shipped</option>
                  <option>Delivered</option>
                  <option selected>Cancelled</option>
                </select>
              </td>
              <td>
                <a href="./Order_details.php">
                  <button class="btn btn-sm d-flex align-items-center gap-2 p-2 custom-btn" onclick="location.href='OrderDetails.php?id=1004'">
                    <i class="fas fa-eye"></i> <span>View Order</span>
                  </button>
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <?php include("./include/JS_Links.php"); ?>
  <script>
    document.getElementById("searchInput").addEventListener("input", function () {
      const filter = this.value.toLowerCase();
      document.querySelectorAll("#ordersBody tr").forEach(row => {
        row.style.display = [...row.children].some(td =>
          td.innerText.toLowerCase().includes(filter)
        ) ? "" : "none";
      });
    });
  </script>
</body>

</html>
