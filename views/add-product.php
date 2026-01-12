
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <nav class="navbar navbar-expand" style="margin-bottom: 80px;">
        <div class="container position-relative">

            <!-- 左：ホーム -->
            <a href="dashboard.php" class="navbar-brand">
                <h1 class="h3 mb-0">
                    <i class="fa-solid fa-house"></i>
                </h1>
            </a>

            <!-- 右：ログアウト -->
            <form action="../actions/logout.php" method="post" class="ms-auto">
                <button type="submit"
                        class="bg-transparent border-0 text-danger fs-5">
                    <i class="fa-solid fa-user-xmark"></i>
                </button>
            </form>

        </div>
    </nav>
    <div class="vh-100 d-flex justify-content-center">
        <div class="w-50 pt-5 mt-3">

            <h1 class="text-center text-info mb-1">
                <i class="fa-solid fa-box-open fw-bold"></i> Add Product
            </h1>

            <form action="../actions/add-product.php" method="post" class="mt-0">
                <div class="row">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Product Name</label>
                        <input type="text" name="product_name" id="product-name" class="form-control" required autofocus>
                    </div>

                    <div class="col">
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" id="price" class="form-control" step="0.1" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="mb-4">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-info w-100">
                    Add
                </button>
            </form>

        </div>
    </div>
</body>

</html>