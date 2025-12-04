<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

$sql = 'SELECT * FROM user ORDER BY id LIMIT 10';
$stmt = $conn->prepare($sql);
$stmt->execute();
$Users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$baseUrl = $_ENV['BASE_URL'];

// นับจำนวนคำขอ pending
$sqlNotif = "SELECT COUNT(*) AS total FROM role_requests WHERE status = 'pending'";
$stmtNotif = $conn->prepare($sqlNotif);
$stmtNotif->execute();
$pendingCount = $stmtNotif->fetch(PDO::FETCH_ASSOC)['total'];
?>

<div class="sidebar">
    <div id="sidebar" class="d-none d-lg-flex flex-column flex-shrink-0 p-3 bg-primary text-white vh-100" style="width: 16rem;">
        <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <img src=" ../public/images/Deena.png" alt="Deena" class="h-11 w-auto" style="width: 50px; height: 50px;" />
        </a>
        <hr class="text-white">

        <nav class="nav nav-pills flex-column mb-auto">
            <a class="nav-link text-white" href=<?php echo $baseUrl . '/index.php'; ?>>
                <i class="fas fa-tachometer-alt me-2"></i> Home page
            </a>
            <a class="nav-link text-white" href=<?php echo $baseUrl . '/dashboard/index.php'; ?>>
                <i class="fas fa-tachometer-alt me-2"></i> Table
            </a>
            <a class="nav-link text-white" href=<?php echo $baseUrl . '/dashboard/chart_page.php'; ?>>
                <i class="fas fa-tachometer-alt me-2"></i> Chart
            </a>
            <a class="nav-link text-white" href=<?php echo $baseUrl . '/dashboard/add_user.php'; ?>>
                <i class="fas fa-tachometer-alt me-2"></i> Add user
            </a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    href="<?php echo $baseUrl . '/dashboard/status.php'; ?>">
                    <span><i class="fas fa-tachometer-alt me-2"></i> Status</span>

                    <?php if ($pendingCount > 0): ?>
                        <span class="badge bg-danger rounded-pill">
                            <?= $pendingCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        </nav>
    </div>
</div>