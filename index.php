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
</head>

<body>
    <h1>Welcome to the Home Page</h1>
    <div class="mb-3">
        <a href="<?php echo $baseUrl . '/login.php'; ?>" class="register-link">
            Don't have an account? Sign up
        </a>
    </div>
</body>

</html>