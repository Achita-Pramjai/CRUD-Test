<?php
require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();


$baseUrl = $_ENV['BASE_URL'];

session_start();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row d-flex align-items-center justify-content-center" style="height: 550px">
            <div class='col-sm-5 '>
                <h1 class="login-title">Sign In</h1>
                <form action="<?php echo $baseUrl . '/actions/login_form.php'; ?>" method="POST">
                    <!-- sweet alert -->
                    <?php if (!empty($_SESSION['message'])): ?>
                        <script>
                            Swal.fire({
                                icon: '<?= $_SESSION['message_type'] ?>',
                                title: 'แจ้งเตือน',
                                text: '<?= $_SESSION['message'] ?>',
                                confirmButtonText: 'ตกลง'
                            });
                        </script>
                    <?php
                        unset($_SESSION['message']);
                        unset($_SESSION['message_type']);
                    endif; ?>

                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">Password</label>
                        <input type="password" name="password" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock">
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="submit" class="btn btn-primary w-100 ">
                            Sign In
                        </button>
                    </div>
                    <div class="mb-3">
                        <a href="<?php echo $baseUrl . '/register.php'; ?>" class="register-link">
                            Don't have an account? Sign up
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>