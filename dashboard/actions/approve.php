<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();
session_start();
$baseUrl = $_ENV['BASE_URL'];
$requestId = $_GET['id'];

// ดึงคำขอ
$sql = "SELECT * FROM role_requests WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$requestId]);
$req = $stmt->fetch(PDO::FETCH_ASSOC);

$targetUserId = $req['user_id'];      // คนที่จะถูกเปลี่ยน role
$newRole = $req['requested_role'];    // role ใหม่

// อัปเดต role ให้ target user
$sqlUpdate = "UPDATE user SET role = ? WHERE id = ?";
$stmt = $conn->prepare($sqlUpdate);
$stmt->execute([$newRole, $targetUserId]);

// อัปเดตคำขอเป็น approved
$sqlStatus = "UPDATE role_requests SET status = 'approved' WHERE id = ?";
$stmt = $conn->prepare($sqlStatus);
$stmt->execute([$requestId]);

header("Location: {$baseUrl}/dashboard/status.php");
$_SESSION['message'] = 'อนุมัติคำขอเปลี่ยน Role สำเร็จ';
$_SESSION['message_type'] = 'success';
exit;
