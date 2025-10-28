<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
  <link href="./style.css" rel="stylesheet" />
</head>

<body>
  <?php include("./include/Header.php"); ?>
  <?php include("./include/Sidebar.php"); ?>

  <main class="main-content py-3">
    <div class="container-fluid px-2">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card shadow-sm">
            <div class="card-header text-center custom-btn">
              <h4 class="mb-0">Add New Product</h4>
            </div>
            <div class="card-body">
              <form action="SaveProduct.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                  <label for="productName" class="form-label">Product Name</label>
                  <input type="text" class="form-control" id="productName" name="product_name" required />
                </div>

                <div class="mb-3">
                  <label for="productPrice" class="form-label">Price (Rs.)</label>
                  <input type="number" class="form-control" id="productPrice" name="price" required />
                </div>

                <!-- Updated Stock Quantity with +/- buttons -->
                <div class="mb-3">
                  <label for="productStock" class="form-label">Stock Quantity</label>
                  <div class="input-group" style="max-width: 200px;">
                    <button type="button" class="btn btn-outline-secondary" onclick="updateQuantity(-1)">-</button>
                    <input type="number" class="form-control text-center" id="productStock" name="stock" value="1" min="1" required />
                    <button type="button" class="btn btn-outline-secondary" onclick="updateQuantity(1)">+</button>
                  </div>
                </div>

                <div class="mb-3">
                  <label for="productCategory" class="form-label">Category</label>
                  <select class="form-select" id="productCategory" name="category" required>
                    <option selected disabled>Select Category</option>
                    <option>Electronics</option>
                    <option>Clothing</option>
                    <option>Books</option>
                    <option>Home & Kitchen</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="productImage" class="form-label">Product Image</label>
                  <input class="form-control" type="file" id="productImage" name="product_image" accept="image/*" required>
                </div>

                <div class="mb-3">
                  <label for="productDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="productDescription" name="description" rows="3" required></textarea>
                </div>

                <div class="d-flex justify-content-end">
                  <button type="submit" class="btn custom-btn">
                    <i class="fas fa-plus-circle me-1"></i> Add Product
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <?php include("./include/JS_Links.php"); ?>

</body>

</html>
