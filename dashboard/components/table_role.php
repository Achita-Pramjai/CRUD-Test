<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';
$baseUrl = $_ENV['BASE_URL'];

$sql = "SELECT rr.id, 
               u.username AS target_user,
               u.email AS target_email,
               rr.requested_role,
               rr.requested_at,
               rr.status,
               staff.username AS requested_by
        FROM role_requests rr
        JOIN user u ON rr.user_id = u.id
        JOIN user staff ON rr.requested_by = staff.id
        WHERE rr.status = 'pending'";

$stmt = $conn->prepare($sql);
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<table class="table table-bordered border-info">
    <tr>
        <th>User</th>
        <th>Email</th>
        <th>Role ที่ขอ</th>
        <th>ผู้ขอ (Staff)</th>
        <th>เวลาที่ขอ</th>
        <th>จัดการ</th>
    </tr>

    <?php if (!empty($requests)): ?>
        <?php foreach ($requests as $req): ?>
            <tr>
                <td><?= $req['target_user'] ?></td>
                <td><?= $req['target_email'] ?></td>
                <td><?= $req['requested_role'] ?></td>
                <td><?= $req['requested_by'] ?></td>
                <td><?= $req['requested_at'] ?></td>
                <td>

                    <a href="<?php echo $baseUrl . '/dashboard/actions/approve.php?id=' . $req['id']; ?>" style="color:green;">อนุมัติ</a>
                    <a href="<?php echo $baseUrl . '/dashboard/actions/reject.php?id=' . $req['id']; ?>" style="color:red;">ปฏิเสธ</a>

                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="6" class="text-center">No requests found</td>
        </tr>
    <?php endif; ?>
</table>