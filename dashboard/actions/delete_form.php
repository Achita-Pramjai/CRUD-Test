<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

session_start();

if (!isset($_GET['id'])) {
    $_SESSION['message'] = "No user ID provided!";
    header("Location: {$baseUrl}/dashboard/table_user.php");
    exit;
}

$id = $_GET['id'];

try {
    $sql = "DELETE FROM user WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $_SESSION['message'] = "User deleted successfully!";
    } else {
        $_SESSION['message'] = "User not found or already deleted!";
    }
} catch (PDOException $e) {
    $_SESSION['message'] = "Error deleting user: " . $e->getMessage();
}

$_SESSION['message'] = "User deleted successfully!";
$_SESSION['message_type'] = 'success';
header("Location: {$baseUrl}/dashboard/index.php");
exit;
