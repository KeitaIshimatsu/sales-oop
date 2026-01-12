<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container vh-100 d-flex flex-column justify-content-start pt-5">
        <h1 class="text-center text-primary mt-2 mb-4 fw-bold">
            LOGIN <i class="fa-solid fa-right-to-bracket"></i>
        </h1>

        <div class="w-50 mx-auto">
            <form action="../actions/login.php" method="post">
                <div class="mb-3">
                    <input type="text"
                           name="username"
                           id="username"
                           class="form-control fw-bold"
                           placeholder="USERNAME"
                           required autofocus>
                </div>

                <div class="mb-5">
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="PASSWORD"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Log in
                </button>

                <p class="text-center mt-3">
                    <button type="button"
                            class="btn btn-danger w-50"
                            onclick="location.href='register.php'">
                        Create an Account
                    </button>
                </p>
            </form>
        </div>
    </div>
</body>

</html>