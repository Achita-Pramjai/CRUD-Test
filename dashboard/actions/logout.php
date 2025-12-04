<?php
session_start();        // เริ่ม session

// ลบ session ทั้งหมด
session_unset();
session_destroy();


require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

// ไปที่หน้า login
header("Location: {$baseUrl}/login.php");
exit;
