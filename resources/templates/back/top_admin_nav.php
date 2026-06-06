
    <div class="container-fluid">

        <!-- برند -->
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <i class="fas fa-store me-2"></i>
            لوازم روز
        </a>

        <!-- دکمه موبایل -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse gap-3 navbar-collapse" id="navbarContent">

            <!-- سمت راست -->
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="../index.php" target="_blank">
                        <i class="fas fa-globe me-1"></i>
                        مشاهده سایت
                    </a>
                </li>

            </ul>

            <!-- سمت چپ -->
            <div class="d-flex align-items-center gap-3">

                <!-- کاربر -->
                <div class="dropdown">

                    <a class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        <div class="user-avatar">

                            <?php echo strtoupper(substr($_SESSION['username'],0,1)); ?>

                        </div>

                        <div class="ms-2">

                            <div class="fw-semibold">
                                <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </div>

                            <small class="text-muted">
                                مدیر سیستم
                            </small>

                        </div>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                خروج
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</nav>