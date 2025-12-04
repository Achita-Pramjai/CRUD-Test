<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">CRUD Test</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-end" id="navbarSupportedContent">

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="position-relative" style="width: 30px; height: 30px;">
                        <img src="../public/images/user.png"
                            class="rounded-circle border shadow w-100 h-100"
                            alt="avatar"
                            style="object-fit: cover;">
                    </div>
                </div>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href=<?php echo $baseUrl . '/dashboard/profile.php'; ?>>Profile</a>
                </li>
            </ul>
        </div>
    </div>
</nav>