<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$baseUrl = $_ENV['BASE_URL'];

session_start();



$user_id = $_SESSION['id'];

// ดึงข้อมูล user ที่ล็อกอินอยู่
$sql = "SELECT * FROM user WHERE id = :id LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$User = $stmt->fetch(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="d-flex vh-100">
        <!-- Sidebar -->
        <?php include_once './components/side_bar.php'; ?>

        <div class="d-flex flex-column flex-grow-1">

            <!-- Navbar -->
            <?php include_once './components/navbar.php'; ?>

            <div class="flex-grow-1 p-4">

                <?php if (!empty($_SESSION['message'])): ?>
                    <div class="alert alert-warning">
                        <?= $_SESSION['message']; ?>
                        <?php unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="container">
                    <div class="card shadow-lg p-4">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="position-relative" style="width: 100px; height: 100px;">
                                <img src="../public/images/user.png"
                                    class="rounded-circle border shadow w-100 h-100"
                                    alt="avatar"
                                    style="object-fit: cover;">
                            </div>
                        </div>

                        <h2 class="mb-4">โปรไฟล์ของฉัน</h2>


                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">อีเมล</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($User['email']); ?>" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">ชื่อผู้ใช้</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($User['username']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">เบอร์โทรศัพ</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($User['Phone_number']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">role</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($User['role']); ?>" readonly>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <a href="<?= $baseUrl ?>/dashboard/index.php" class="btn btn-primary">Back</a>
                            <a onclick="return confirm('คุณต้องการออกจากระบบหรือไม่?');" href="<?= $baseUrl ?>/dashboard/actions/logout.php" class="btn btn-danger">Logout</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>