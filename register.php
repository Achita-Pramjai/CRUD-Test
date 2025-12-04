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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row d-flex align-items-center justify-content-center" style="height: 600px">
            <div class='col-sm-5 '>
                <?php if (!empty($_SESSION['message'])): ?>
                    <div class="alert alert-warning" role="alert">
                        <?php echo $_SESSION['message']; ?>
                        <button type="button" class=""></button>
                        <?php unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>
                <h1 class="login-title">Register</h1>
                <form action="<?php echo $baseUrl . '/actions/register_form.php'; ?>" method="POST">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="text" name="email" class="form-control" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="name">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">PhoneNumber</label>
                        <input type="text" name="phonenumber" class="form-control" placeholder="xxx-xxx-xxxx">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="******">
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="submit" class="btn btn-primary w-100 ">
                            submit
                        </button>
                    </div>
                    <div class="mb-3">
                        <a href="<?php echo $baseUrl . '/login.php'; ?>" class="register-link">
                            go back to login
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>