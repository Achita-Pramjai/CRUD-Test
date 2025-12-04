<div id="sidebar" class="d-none d-lg-flex flex-column flex-shrink-0 p-3 bg-primary text-white vh-100" style="width: 16rem;">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src=" public/images/Deena.png" alt="Deena" class="h-11 w-auto" style="width: 50px; height: 50px;" />
    </a>
    <hr class="text-white">

    <?php

    // เช่น $_SESSION['role'] = 'admin' หรือ 'staff' 
    if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'staff')):
    ?>
        <a class="nav-link text-white" href="<?php echo $baseUrl . '/dashboard/index.php'; ?>">
            <i class="fas fa-tachometer-alt me-2"></i> แดชบอร์ด
        </a>
    <?php endif; ?>
</div>