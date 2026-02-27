<nav class="navbar navbar-expand-lg" style="background-color: #1a1a1a; border-bottom: 3px solid #d4af37;" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="http://localhost/uas/uas/index.php">RESTORAN</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="http://localhost/UAS/UAS/jenis%20menu/index.php">JENIS MENU</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="http://localhost/UAS/UAS/supplier/index.php">SUPPLIER</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="http://localhost/UAS/UAS/menu/index.php">MENU</a>
                    </li>
                   
                    
                </ul>
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user-circle me-1"></i>
                            <?php echo isset($_SESSION['ses_username']) ? htmlspecialchars($_SESSION['ses_username']) : (isset($_COOKIE['coo_username']) ? htmlspecialchars($_COOKIE['coo_username']) : 'User'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">
                                <i class="fa-solid fa-user me-1"></i>
                                User
                            </h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-solid fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fa-solid fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>