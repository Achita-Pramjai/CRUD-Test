<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/db_config.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();


$baseUrl = $_ENV['BASE_URL'];

session_start();
$user = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = 'SELECT * FROM user WHERE id = :id LIMIT 1';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        $_SESSION['message'] = "User not found!";
        header("Location: table_user.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="d-flex vh-100">
        <!-- Sidebar -->
        <?php include_once './components/side_bar.php'; ?>

        <div class="d-flex flex-column flex-grow-1">
            <!-- Navbar  -->
            <?php include_once './components/navbar.php'; ?>
            <div class="flex-grow-1 p-4 ">
                <!-- sweet alert -->
                <?php if (!empty($_SESSION['message'])): ?>
                    <script>
                        Swal.fire({
                            icon: '<?= $_SESSION['message_type'] ?>',
                            title: 'แจ้งเตือน',
                            text: '<?= $_SESSION['message'] ?>',
                            confirmButtonText: 'ตกลง'
                        });
                    </script>
                <?php
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                endif; ?>
                <form action="<?php echo $baseUrl . '/dashboard/actions/edit_form.php'; ?>" method="POST">
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="text" name="email" class="form-control" placeholder="name@example.com" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="name" value="<?= htmlspecialchars($user['username'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">PhoneNumber</label>
                        <input type="text" name="phonenumber" class="form-control" placeholder="xxx-xxx-xxxx" value="<?= htmlspecialchars($user['phonenumber'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword5" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="******">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="" disabled selected>Choose role</option>
                            <option value="admin">admin</option>
                            <option value="staff">staff</option>
                            <option value="members">members</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="update" class="btn btn-primary w-100 ">
                            edit
                        </button>
                    </div>


                </form>
            </div>
        </div>
</body>

</html>