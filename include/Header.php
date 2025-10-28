 <header class="header py-lg-2 py-md-2 py-3 shadow-sm w-100">
    <div class="container-fluid d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-link text-white p-0 fs-4 icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
          <i class="fas fa-bars"></i>
        </button>
        <a href="index.php">
          <img src="images/Logo.png" alt="Logo" class="img-fluid" style="max-height: 40px;" />
        </a>
      </div>

      <div class="flex-grow-1 mx-5 search-full">
        <form class="d-flex align-items-center bg-white rounded px-2 w-100" method="post">
          <input class="d-block w-100 fs-6 border-0 ms-2" type="search" placeholder="Search" />
          <button class="btn btn-sm text-muted fs-5 border-0"><i class="fas fa-search"></i></button>
        </form>
      </div>

      <div class="d-flex align-items-center gap-lg-3 gap-1 position-relative">
        <button class="btn icon-btn search-icon d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#searchModal">
          <i class="fas fa-search"></i>
        </button>
        <button id="fullscreenToggle" class="btn icon-btn">
          <i class="fas fa-expand fs-5"></i>
        </button>

        <div class="dropdown">
          <button class="btn icon-btn position-relative p-0" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px;">
            <i class="fas fa-bell fs-5"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill">3</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="width: 250px;">
            <li><h6 class="dropdown-header text-primary fw-semibold">Notifications</h6></li>
            <li><hr class="dropdown-divider m-0" /></li>
            <li><a class="dropdown-item d-flex align-items-start gap-2 py-2" href="#"><i class="fas fa-user text-primary pt-1"></i><div><strong>3 new users</strong><br><small class="text-muted">joined recently</small></div></a></li>
            <li><a class="dropdown-item d-flex align-items-start gap-2 py-2" href="#"><i class="fas fa-envelope text-success pt-1"></i><div><strong>2 new messages</strong><br><small class="text-muted">Check your inbox</small></div></a></li>
            <li><a class="dropdown-item d-flex align-items-start gap-2 py-2" href="#"><i class="fas fa-exclamation-triangle text-warning pt-1"></i><div><strong>1 system alert</strong><br><small class="text-muted">Needs attention</small></div></a></li>
          </ul>
        </div>

        <a href="Profile.php" class="d-inline-block p-0 border-0 bg-transparent" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
          <img src="./images/User_img.jpg" alt="User" class="img-fluid w-100 h-100 object-fit-cover" />
        </a>
      </div>
    </div>
  </header>
    <!-- Search Modal_Start -->
    
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content p-2">
                <form class="d-flex align-items-center bg-white rounded px-2 w-100" method="post">
                    <input class="d-block w-100 fs-6 border-0 ms-2" type="search" placeholder="Search" />
                    <button class="btn btn-sm text-muted border-0"><i class="fas fa-search"></i></button>
                </form>
              </div>
        </div>
      </div>
      <!-- Search Modal_End -->