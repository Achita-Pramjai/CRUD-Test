<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

// รับค่าจาก GET
$day = $_GET['day'] ?? '';
$month = $_GET['month'] ?? '';
$year = $_GET['year'] ?? '';

// Query พื้นฐาน
$sql = "SELECT product_name, qty FROM products WHERE 1=1";
$params = [];

// Filter วัน
if (!empty($day)) {
    $sql .= " AND sale_day = :day";
    $params[':day'] = $day;
}

// Filter เดือน
if (!empty($month)) {
    $sql .= " AND sale_month = :month";
    $params[':month'] = $month;
}

// Filter ปี
if (!empty($year)) {
    $sql .= " AND sale_year = :year";
    $params[':year'] = $year;
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$Users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// เตรียมข้อมูลให้ Chart.js
$products = [];
$sold = [];

foreach ($Users as $row) {
    $products[] = $row['product_name'];
    $sold[] = (int)$row['qty'];
}

$baseUrl = $_ENV['BASE_URL'];
?>


<!DOCTYPE html>
<html>

<head>
    <title>Product Sales Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <h2>ยอดขายสินค้า</h2>
    <canvas id="myChart" width="300" height="100"></canvas>
    <form method="GET" action="">
        <label>วัน: </label>
        <select name="day">
            <option value="">ทั้งหมด</option>
            <?php for ($i = 1; $i <= 31; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>เดือน: </label>
        <select name="month">
            <option value="">ทั้งหมด</option>
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>ปี: </label>
        <select name="year">
            <option value="">ทั้งหมด</option>
            <?php for ($i = 2025; $i <= 2030; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <button type="submit">ค้นหา</button>
    </form>
    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar', // กราฟแท่ง
            data: {
                labels: <?php echo json_encode($products); ?>,
                datasets: [{
                    label: 'จำนวนขายได้',
                    data: <?php echo json_encode($sold); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>