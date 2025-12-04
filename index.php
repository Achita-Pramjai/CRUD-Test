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
    <div class="d-flex vh-100">
        <!-- Sidebar -->
        <?php include_once './components/side_bar.php'; ?>

        <div class="d-flex flex-column flex-grow-1">
            <!-- Navbar  -->
            <?php include_once './components/navbar.php'; ?>

            <!-- Main content -->
            <div class="flex-grow-1 p-4 text-center">
                <h1>Welcome to the Home Page</h1>
                <div class="row g-4 mt-3">
                    <div class="col-md-4">
                        <?php include './components/card_burge.php'; ?>
                    </div>

                    <div class="col-md-4">
                        <?php include './components/card_pizza.php'; ?>
                    </div>

                    <div class="col-md-4">
                        <?php include './components/card_coffee.php'; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <!-- <a href="<?php echo $baseUrl . '/login.php'; ?>" class="register-link">
                        Don't have an account? Sign up
                    </a> -->
                </div>
            </div>
        </div>
</body>

</html>