<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Enhanced Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet" />
    <link href="./style.css" rel="stylesheet" />
</head>

<body>
    <?php include("./include/Header.php"); ?>
    <?php include("./include/Sidebar.php"); ?>

    <main class="main-content py-3">
        <div class="container mt-4">
            <h4 class="fw-bold mb-4">Create New Offer / Discount Code</h4>
            <form>
                <!-- Coupon Code -->
                <div class="mb-3">
                    <label for="couponCode" class="form-label fw-semibold">Coupon Code</label>
                    <input type="text" class="form-control" id="couponCode" placeholder="e.g., SAVE10">
                </div>

                <!-- Discount Type -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Discount Type</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="discountType" id="percent" value="percent" checked>
                            <label class="form-check-label" for="percent">Percentage (e.g., 10%)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="discountType" id="fixed" value="fixed">
                            <label class="form-check-label" for="fixed">Fixed Amount (e.g., Rs. 500)</label>
                        </div>
                    </div>
                </div>

                <!-- Discount Value -->
                <div class="mb-3">
                    <label for="discountValue" class="form-label fw-semibold">Discount Value</label>
                    <input type="number" class="form-control" id="discountValue" placeholder="Enter discount amount">
                </div>

                <!-- Minimum Order Value -->
                <div class="mb-3">
                    <label for="minOrder" class="form-label fw-semibold">Minimum Order Value</label>
                    <input type="number" class="form-control" id="minOrder" placeholder="e.g., 1000">
                </div>

                <!-- Expiry Date -->
                <div class="mb-3">
                    <label for="expiryDate" class="form-label fw-semibold">Expiry Date</label>
                    <input type="date" class="form-control" id="expiryDate">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Create Offer</button>
            </form>
        </div>

    </main>

    <?php include("./include/JS_Links.php"); ?>
</body>

</html>