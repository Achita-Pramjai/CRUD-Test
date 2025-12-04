<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db_config.php';

$sql = 'SELECT * FROM user ORDER BY id LIMIT 10';
$stmt = $conn->prepare($sql);
$stmt->execute();
$Users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$baseUrl = $_ENV['BASE_URL'];
?>

<div class="row">
    <div class="col-md-12">
        <table class="table table-bordered border-info">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($Users) > 0) : ?>
                    <?php $i = 1; ?>
                    <?php foreach ($Users as $User) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $User['email']; ?></td>
                            <td><?= $User['username']; ?></td>
                            <td><?= $User['role']; ?></td>
                            <td>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                    <a href="edit.php?id=<?= $User['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="<?php echo $baseUrl . '/dashboard/actions/delete_form.php?id=' . $User['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                <?php endif; ?>
                                <div class="mb-3">
                                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
                                        <form action="<?php echo $baseUrl . '/dashboard/actions/edit_role.php'; ?>" method="POST">
                                            <input type="hidden" name="target_user_id" value="<?= $User['id'] ?>">
                                            <select class="form-select" name="requested_role" required>
                                                <option value="" disabled selected><?= $User['role']; ?></option>
                                                <option value=""></option>
                                                <option value="staff">staff</option>
                                                <option value="members">members</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-warning mt-2">Change</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" class="text-center">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>