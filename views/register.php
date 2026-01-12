<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- bootstrap cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="vh-100 d-flex justify-content-center">
        <div class="w-50 pt-5 mt-3">

            <h1 class="text-center text-danger mb-1">
                <i class="fa-solid fa-user-plus fw-bold"></i> Registration
            </h1>

            <form action="../actions/register.php" method="post" class="mt-0">
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="first-name" class="form-label">First Name</label>
                            <input type="text" name="first_name" id="first-name" class="form-control" required autofocus>
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3">
                            <label for="last-name" class="form-label">Last Name</label>
                            <input type="text" name="last_name" id="last-name" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">UserName</label>
                        <input type="text" name="username" id="username" class="form-control" maxlength="15" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" minlength="8" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger w-100">
                    Register
                </button>
            </form>

        </div>
    </div>
</body>

</html>