<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Categories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
  <link href="./style.css" rel="stylesheet" />
</head>

<body>
  <?php include("./include/Header.php"); ?>
  <?php include("./include/Sidebar.php"); ?>

  <main class="main-content py-3">
    <div class="container-fluid px-2">
      <h4 class="mb-4">Category Management</h4>

      <!-- Add Category Form -->
      <div class="card mb-4">
        <div class="card-header fw-bold">Add New Category</div>
        <div class="card-body">
          <form action="SaveCategory.php" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Category Name</label>
                <input type="text" name="category_name" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Icon/Image (Optional)</label>
                <input type="file" name="category_icon" class="form-control" accept="image/*">
              </div>
            </div>
            <div class="text-end mt-3">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-plus-circle me-1"></i> Add Category
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Category List Table -->
      <div class="card">
        <div class="card-header fw-bold">All Categories</div>
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Icon</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Example static rows - replace with dynamic PHP -->
              <tr>
                <td>1</td>
                <td><img src="uploads/mobile.png" alt="Mobile" width="30"></td>
                <td>Mobile</td>
                <td>mobile</td>
                <td>
                  <a href="EditCategory.php?id=1" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                  <a href="DeleteCategory.php?id=1" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="fas fa-trash-alt"></i></a>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td><img src="uploads/laptop.png" alt="Laptop" width="30"></td>
                <td>Laptop</td>
                <td>laptop</td>
                <td>
                  <a href="EditCategory.php?id=2" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                  <a href="DeleteCategory.php?id=2" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="fas fa-trash-alt"></i></a>
                </td>
              </tr>
              <!-- End Example -->
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>

  <?php include("./include/JS_Links.php"); ?>
</body>

</html>
