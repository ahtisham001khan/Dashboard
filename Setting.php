<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <link href="./style.css" rel="stylesheet" />
</head>

<body>
    <?php include("./include/Header.php"); ?>
    <?php include("./include/Sidebar.php"); ?>

    <main class="main-content py-3">
        <div class="container-fluid">
            <h3 class="mb-4">Settings</h3>

            <!-- General Settings -->
            <!-- General Settings -->
<div class="card border-primary shadow-sm mb-4">
    <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
        <i class="fas fa-cogs me-2"></i> General Settings
    </div>
    <div class="card-body">
        <form class="row g-3" enctype="multipart/form-data">
            <div class="col-md-6">
                <label for="siteLogo" class="form-label">Website Logo</label>
                <input class="form-control" type="file" id="siteLogo" accept="image/*">
                <div class="mt-2">
                    <img src="./assets/logo.png" alt="Current Logo" height="50" class="border rounded" />
                    <small class="text-muted ms-2">Current Logo</small>
                </div>
            </div>
            <div class="col-md-6">
                <label for="siteName" class="form-label">Website Name</label>
                <input type="text" class="form-control" id="siteName" value="My Dashboard">
            </div>
            <div class="col-md-6">
                <label for="adminEmail" class="form-label">Admin Email</label>
                <input type="email" class="form-control" id="adminEmail" value="admin@example.com">
            </div>
            <div class="col-md-6">
                <label for="timezone" class="form-label">Time Zone</label>
                <select class="form-select" id="timezone">
                    <option selected>Asia/Karachi</option>
                    <option>Asia/Dubai</option>
                    <option>Europe/London</option>
                    <option>America/New_York</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="language" class="form-label">Language</label>
                <select class="form-select" id="language">
                    <option selected>English</option>
                    <option>Urdu</option>
                    <option>Arabic</option>
                </select>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>


            <!-- Security Settings -->
            <div class="card border-primary shadow-sm mb-4">
                <div class="card-header text-white d-flex align-items-center" style="background-color: #3f51b5;">
                    <i class="fas fa-shield-alt me-2"></i> Security Settings
                </div>
                <div class="card-body">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="currentPassword">
                        </div>
                        <div class="col-md-6">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="newPassword">
                        </div>
                        <div class="col-md-6">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning"><i class="fas fa-lock me-1"></i> Update Password</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <?php include("./include/JS_Links.php"); ?>
</body>

</html>
