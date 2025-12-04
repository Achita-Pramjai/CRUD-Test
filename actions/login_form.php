<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

session_start();

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!empty($email) && !empty($password)) {

    $sql = 'SELECT * FROM user WHERE email = :email';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if (password_verify($password, $user['password'])) {

            // สร้าง Session
            $_SESSION['checklogin'] = true;
            $_SESSION['email'] = $user['email'];
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                $_SESSION['message'] = 'เข้าสู่ระบบสำเร็จ';
                $_SESSION['message_type'] = 'success';
                header("Location: {$baseUrl}/dashboard/index.php");
                exit;
            } else {
                $_SESSION['message'] = 'เข้าสู่ระบบสำเร็จ';
                $_SESSION['message_type'] = 'success';
                header("Location: {$baseUrl}/index.php");
                exit;
            }
        } else {
            $_SESSION['message'] = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
            $_SESSION['message_type'] = 'error';

            header("Location: {$baseUrl}/login.php");
            exit;
        }
    } else {
        $_SESSION['message'] = 'ไม่พบชื่อผู้ใช้';
        $_SESSION['message_type'] = 'error';
        header("Location: {$baseUrl}/login.php");
        exit;
    }
} else {
    $_SESSION['message'] = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    $_SESSION['message_type'] = 'error';
    header("Location: {$baseUrl}/login.php");
    exit;
}
