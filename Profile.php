<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Profile</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="./style.css" rel="stylesheet" />
</head>

<body>
  <!-- Header_Start -->
  <?php include("./include/Header.php"); ?>
  <!-- Header_End -->

  <!-- Sidebar_Start -->
  <?php include("./include/Sidebar.php"); ?>
  <!-- Sidebar_End -->

  <main class="main-content mt-5">
    <div class="container-fluid">
      <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-6 col-md-12 mb-4">
          <div class="card profile-card text-center">
            <div class="card-body">
              <img src="./images/User_img.jpg" alt="User Profile" class="rounded-circle profile-img mb-3" style="width: 100px; height: 100px; border: 3px solid #3f51b5;" />
              <h4 class="fw-semibold mb-1" style="color: #3f51b5;">John Doe</h4>
              <p class="text-muted mb-4">johndoe@example.com</p>
              <hr class="my-4" />
              <div class="text-start">
                <h5 class="section-title" style="color: #3f51b5;">Personal Information</h5>
                <div class="mb-3">
                  <i class="fas fa-user me-2"></i><strong>Full Name:</strong> <span class="ms-1">John Doe</span>
                </div>
                <div class="mb-3">
                  <i class="fas fa-envelope me-2"></i><strong>Email:</strong> <span class="ms-1">johndoe@example.com</span>
                </div>
                <div class="mb-3">
                  <i class="fas fa-phone me-2"></i><strong>Phone:</strong> <span class="ms-1">+1 234 567 890</span>
                </div>
                <div class="mb-3">
                  <i class="fas fa-map-marker-alt me-2"></i><strong>Location:</strong> <span class="ms-1">New York, USA</span>
                </div>
              </div>
              <div class="text-center mt-4">
                <a href="#" class="btn w-100 w-sm-auto" style="background-color: #3f51b5; color: white;">
                  <i class="fas fa-pen me-1"></i> Edit Profile
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-6 col-md-12 mb-4">
          <!-- xPay Accounts -->
          <div class="card profile-card mb-4">
            <div class="card-body">
              <h5 class="section-title" style="color: #3f51b5;">My xPay Accounts</h5>

              <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
                <span class="w-100">Account: **** **** **** 1234</span>
                <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
                  <button class="btn btn-danger btn-sm w-100 w-sm-auto">Block</button>
                  <button class="btn btn-success btn-sm w-100 w-sm-auto">Unblock</button>
                </div>
              </div>

              <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                <span class="w-100">Account: **** **** **** 5678</span>
                <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
                  <button class="btn btn-danger btn-sm w-100 w-sm-auto">Block</button>
                  <button class="btn btn-success btn-sm w-100 w-sm-auto">Unblock</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Bills Section -->
          <div class="card shadow-sm rounded-4 border-0 mb-4">
            <div class="card-body">
              <h5 class="fw-bold mb-4" style="color: #3f51b5;">
                <i class="bi bi-receipt-cutoff me-2"></i> My Bills
              </h5>

              <!-- Single Bill Item -->
              <div class="mb-4 p-3 rounded-3 bg-light d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex align-items-center gap-3">
                  <i class="bi bi-telephone-fill fs-4 text-info"></i>
                  <div>
                    <h6 class="mb-1 fw-semibold">Phone Bill</h6>
                    <span class="badge bg-success rounded-pill">Paid</span>
                  </div>
                </div>
                <button class="btn btn-sm d-flex align-items-center gap-2" style="background-color: #3f51b5; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; transition: background-color 0.3s;">
                  <i class="fas fa-eye"></i> <span>View Bill</span>
                </button>

              </div>

              <div class="mb-4 p-3 rounded-3 bg-light d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex align-items-center gap-3">
                  <i class="bi bi-wifi fs-4 text-warning"></i>
                  <div>
                    <h6 class="mb-1 fw-semibold">Internet Bill</h6>
                    <span class="badge bg-danger rounded-pill">Pending</span>
                  </div>
                </div>
                <button class="btn btn-danger btn-sm mt-2 mt-md-0">Pay Now</button>
              </div>

              <div class="mb-4 p-3 rounded-3 bg-light d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex align-items-center gap-3">
                  <i class="bi bi-house-door-fill fs-4 text-secondary"></i>
                  <div>
                    <h6 class="mb-1 fw-semibold">House Rent</h6>
                    <span class="badge bg-success rounded-pill">Paid</span>
                  </div>
                </div>
                <button class="btn btn-sm d-flex align-items-center gap-2" style="background-color: #3f51b5; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; transition: background-color 0.3s;">
                  <i class="fas fa-eye"></i> <span>View Bill</span>
                </button>

              </div>

              <div class="p-3 rounded-3 bg-light d-flex justify-content-between align-items-center flex-wrap">
                <div class="d-flex align-items-center gap-3">
                  <i class="bi bi-cash-coin fs-4 text-success"></i>
                  <div>
                    <h6 class="mb-1 fw-semibold">Income Tax</h6>
                    <span class="badge bg-danger rounded-pill">Pending</span>
                  </div>
                </div>
                <button class="btn btn-danger btn-sm mt-2 mt-md-0">Pay Now</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

</body>

<!-- JS_Links_Start -->
<?php include("./include/JS_Links.php"); ?>
<!-- JS_Links_End -->

</html>