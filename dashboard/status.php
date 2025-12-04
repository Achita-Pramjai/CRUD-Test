<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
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

    <div class="d-flex ">
        <!-- Sidebar -->
        <?php include_once './components/side_bar.php'; ?>

        <div class="d-flex  flex-column flex-grow-1">

            <!-- Navbar  -->
            <?php include_once './components/navbar.php'; ?>

            <!-- Main content -->
            <div class="flex-grow-1 p-4 text-center">
                <div class="flex-grow-1 p-4 ">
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
                    <h3>Welcome to the status Page</h3>
                    <?php include_once './components/table_role.php'; ?>


                </div>
            </div>
</body>

</html>