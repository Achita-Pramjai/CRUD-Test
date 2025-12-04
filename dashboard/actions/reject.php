<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();
session_start();

$baseUrl = $_ENV['BASE_URL'];


$baseUrl = $_ENV['BASE_URL'];
$requestId = $_GET['id'];

$sql = "UPDATE role_requests SET status = 'rejected' WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$requestId]);

header("Location: {$baseUrl}/dashboard/status.php");
$_SESSION['message'] = 'ปฏิเสธคำขอเปลี่ยน Role สำเร็จ';
exit;
