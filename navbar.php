<nav class="navbar navbar-expand-lg fixed-top custom-navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            ODYX
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? ' active' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= basename($_SERVER['PHP_SELF']) === 'shop.php' ? ' active' : '' ?>" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= basename($_SERVER['PHP_SELF']) === 'product.php' ? ' active' : '' ?>" href="product.php">Product</a>
                </li>
            </ul>
            <form class="d-flex me-3" action="shop.php" method="GET">
                <input class="form-control form-control-sm me-2" type="search" name="search" placeholder="Search products..." aria-label="Search">
                <button class="btn btn-primary-custom btn-sm" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <div class="dropdown">
                <a href="#" class="user-icon-link d-flex align-items-center justify-content-center"
                    id="userDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-3 custom-dropdown" aria-labelledby="userDropdown">
                    <li>
                        <h6 class="dropdown-header">Welcome!</h6>
                    </li>
                    <?php if(isset($_SESSION['user'])): ?>
                    <li class="nav-item">
                        <p class="nav-link"><?= h($_SESSION["user"]) ?></p>
                    </li>
                    <li>
                        <form method="post" action="logout.php" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit" name="logout" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                    <?php else: ?>
                    <li><a class="dropdown-item" href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                    <li><a class="dropdown-item" href="register.php"><i class="bi bi-pencil-square me-2"></i>Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</nav>

<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-info"><?= h($_SESSION['msg']) ?></div>
<?php unset($_SESSION['msg']); endif; ?>
