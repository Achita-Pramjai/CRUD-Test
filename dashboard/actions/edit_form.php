<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

session_start();
$id = $_POST['id'];

if (isset($_POST['update'])) {
    $id = $_POST['id'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $Phone_number = $_POST['phonenumber'] ?? '';
    $role = $_POST['role'] ?? '';



    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET email=:email, username=:username, password=:password, Phone_number=:Phone_number, role=:role WHERE id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':Phone_number', $Phone_number);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $_SESSION['message'] = "User updated successfully!";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error updating user: " . $e->getMessage();
    }

    // redirect กลับไปหน้า table_user.php
    $_SESSION['message_type'] = 'success';
    $_SESSIO['message'] = "User updated successfully!";
    header("Location: {$baseUrl}/dashboard/edit.php");
    exit;
} else {
    $_SESSION['message'] = "No data submitted!";

    header("Location: {$baseUrl}/dashboard/edit.php");
    exit;
}
