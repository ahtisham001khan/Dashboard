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

            <div class="product-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>All Products</h2>
                </div>
                <!-- Font Awesome 6 CDN (add in <head> if not already) -->
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

                <div class="filter-box mb-4 p-3 bg-white rounded shadow-sm border">
                    <div class="row g-3 align-items-center">

                        <!-- 🔍 Search -->
                        <div class="col-md-5 col-lg-4">
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-search text-secondary"></i></span>
                                <input type="text" id="searchInput" class="form-control" placeholder="Search by name...">
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-3">
                            <select class="form-select" id="categorySelect">
                                <option value="all" selected>All Categories</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Clothing">Clothing</option>
                                <option value="Accessories">Accessories</option>
                                <option value="Footwear">Footwear</option>
                                <option value="Home Goods">Home Goods</option>
                                <option value="Kitchen Appliances">Kitchen Appliances</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-lg-2 d-grid">
                            <button class="btn btn-outline-danger" id="clearBtn">
                                <i class="fas fa-xmark me-1"></i> Clear
                            </button>
                        </div>
                        <div class="col-md-6 col-lg-1 d-grid">
                            <a href="./Discount.php" class="btn btn-warning text-white">
                                <i class="fas fa-percent me-1"></i>
                        </div></a>
                        <div class="col-md-6 col-lg-2 d-grid">
                            <a href="./Add_Product.php" class="btn btn-primary" >
                                <i class="fas fa-box-open me-2"></i> Add Product
                            </a>
                        </div>

                    </div>
                </div>


                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productTable">
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Smart Watch Pro</td>
                                <td>Electronics</td>
                                <td>$99.99</td>
                                <td>20</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Wireless Headphones</td>
                                <td>Electronics</td>
                                <td>$79.99</td>
                                <td>55</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Cotton T-Shirt</td>
                                <td>Clothing</td>
                                <td>$24.50</td>
                                <td>150</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Leather Wallet</td>
                                <td>Accessories</td>
                                <td>$35.00</td>
                                <td>80</td>
                                <td><span class="badge bg-warning text-dark rounded-pill px-3 py-2">Inactive</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Gaming Keyboard</td>
                                <td>Electronics</td>
                                <td>$120.00</td>
                                <td>15</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Running Shoes</td>
                                <td>Footwear</td>
                                <td>$65.00</td>
                                <td>100</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Stainless Steel Bottle</td>
                                <td>Home Goods</td>
                                <td>$18.75</td>
                                <td>200</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Bluetooth Speaker</td>
                                <td>Electronics</td>
                                <td>$45.00</td>
                                <td>70</td>
                                <td><span class="badge bg-warning text-dark rounded-pill px-3 py-2">Inactive</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Denim Jeans</td>
                                <td>Clothing</td>
                                <td>$55.99</td>
                                <td>90</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./images/User_img.jpg" alt="product" class="img-thumbnail" style="width: 60px; height: 60px;"></td>
                                <td>Coffee Maker</td>
                                <td>Kitchen Appliances</td>
                                <td>$70.00</td>
                                <td>30</td>
                                <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-info"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- JS Links -->
    <?php include("./include/JS_Links.php"); ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('searchInput');
            const categorySelect = document.getElementById('categorySelect');
            const clearBtn = document.getElementById('clearBtn');
            const tableRows = document.querySelectorAll('#productTable tr');

            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedCategory = categorySelect.value;

                tableRows.forEach(row => {
                    const name = row.children[1]?.textContent.toLowerCase();
                    const category = row.children[2]?.textContent;

                    const matchesSearch = name?.includes(searchTerm);
                    const matchesCategory = selectedCategory === 'all' || selectedCategory === category;

                    row.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);
            categorySelect.addEventListener('change', filterTable);

            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                categorySelect.value = 'all';
                filterTable();
            });
        });
    </script>
</body>

</html>