<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

session_start();

$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$phonenumber = $_POST['phonenumber'];
$role = $_POST['role'];

$options = [
    'cost' => 13,
];
$hashPassword = password_hash($password, PASSWORD_BCRYPT, $options);

$sql = 'INSERT INTO user (email, username, password, Phone_number, role) VALUES (:email, :username, :password ,:Phone_number, :role)';
$stmt = $conn->prepare($sql);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':Phone_number', $phonenumber);
$stmt->bindParam(':password', $hashPassword);
$stmt->bindParam(':role', $role);
$stmt->execute();

if ($stmt) {
    header("Location: {$baseUrl}/dashboard/add_user.php");
    $_SESSION['message'] = 'เพิ่มข้อมูลผู้ใช้สำเร็จ';
    exit;
} else {
    header("Location: {$baseUrl}/dashboard/add_user.php");
    exit;
}
