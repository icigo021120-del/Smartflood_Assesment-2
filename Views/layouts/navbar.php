<nav class="navbar navbar-expand-lg navbar-dark" id="mainNav">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php?page=dashboard">
            <div class="brand-icon"><i class="fas fa-water"></i></div>
            <div>
                <div class="brand-name">SmartFlood</div>
                <div class="brand-sub">Sensor System</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['page'] ?? '') === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($_GET['page'] ?? '') === 'monitoring' ? 'active' : '' ?>" href="index.php?page=monitoring">
                        <i class="fas fa-map-marked-alt me-1"></i> Monitoring
                    </a>
                </li>
            </ul>
            <div class="navbar-user d-flex align-items-center gap-3">
                <div class="user-info text-end d-none d-md-block">
                    <div class="user-name"><?= htmlspecialchars($_SESSION['user_nama'] ?? '') ?></div>
                    <div class="user-role">Operator</div>
                </div>
                <div class="user-avatar"><i class="fas fa-user"></i></div>
                <a href="index.php?page=logout" class="btn btn-logout btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>
