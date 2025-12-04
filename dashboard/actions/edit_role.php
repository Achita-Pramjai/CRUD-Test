<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();
session_start();

$baseUrl = $_ENV['BASE_URL'];

$staffId = $_SESSION['id'];  // staff ที่ล็อกอินอยู่
$targetUserId = $_POST['target_user_id']; // ผู้ถูกเปลี่ยน role
$requestedRole = $_POST['requested_role'];

// เพิ่มคำขอ
$sql = "INSERT INTO role_requests (user_id, requested_role, requested_by)
        VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$targetUserId, $requestedRole, $staffId]);


$_SESSION['message_type'] = 'success';
$_SESSION['message'] = "User updated successfully!";
header("Location: {$baseUrl}/dashboard/index.php");
exit;
