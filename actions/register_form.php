<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

session_start();

$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$phonenumber = $_POST['phonenumber'];

if (!empty($email) && !empty($password)  && !empty($username) && !empty($phonenumber)) {
    $options = [
        'cost' => 13,
    ];
    $hashPassword = password_hash($password, PASSWORD_BCRYPT, $options);

    $sql = 'INSERT INTO user (email, username, password, Phone_number) VALUES (:email, :username, :password ,:Phone_number)';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':Phone_number', $phonenumber);
    $stmt->bindParam(':password', $hashPassword);
    $stmt->execute();
    if ($stmt) {
        $_SESSION['message'] = 'เข้าสู่ระบบสำเร็จ';
        $_SESSION['message_type'] = 'success';
        header("Location: {$baseUrl}/index.php");
        exit;
    }
} else {
    $_SESSION['message'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    $_SESSION['message_type'] = 'error';
    header("Location: {$baseUrl}/register.php");
    exit;
}
