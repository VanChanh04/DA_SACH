<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
    <link rel="stylesheet" href="<?=APPURL?>/Css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


    <link rel="stylesheet" href="<?=APPURL?>/Css/style.css">
</head>
<body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <!-- Toggle button -->
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i> <!-- Hamburger icon -->
                </button>
    
                <!-- Collapsible wrapper -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Navbar brand -->
                    <a class="navbar-brand mt-2 mt-lg-0" href="#">
                        <img src="<?=APPURL?>/Upload/logocomic.png" height="15" alt="MDB Logo" loading="lazy" />
                    </a>
                    <!-- Left links -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ml-5">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Trang Chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?url=page/products">Sách</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?url=page/about">Giới Thiệu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?url=page/contact">Liên Hệ</a>
                        </li>
                    </ul>
                </div>
                <!-- Collapsible wrapper -->
    
                <!-- Right elements -->
                <div class="d-flex align-items-center">
                    <!-- Icon search -->
                    <!-- Input tìm kiếm -->
                    <input type="text" class="search-input" id="searchInput" placeholder="Tìm kiếm<?=APPURL?>.">
                    <a class="text-reset me-3" href="javascript:void(0);" id="searchIcon">
                        <i class="fas fa-search"></i> <!-- Biểu tượng tìm kiếm -->
                    </a>
    
                    <a class="text-reset me-3" href="?url=product/cart">
                        <i class="fas fa-shopping-cart"></i> <!-- Giỏ hàng -->
                    </a>
    
                    <!-- Avatar Dropdown -->
                    <div class="dropdown">
                        <a class="dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdownMenuAvatar" role="button" data-toggle="dropdown" aria-expanded="false">
                            <img src="<?=APPURL?>/Upload/icon-user.png" class="rounded-circle" height="25" alt="Black and White Portrait of a Man" loading="lazy" />
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuAvatar">
                            <?php
                            if(isset($_SESSION['user'])):

                            ?>
                            
                        <?php if(($_SESSION['user']['rights']) === "admin"): ?>
                            <li><a class="dropdown-item" href="#">Thông tin</a></li>
                            <li><a class="dropdown-item" href="<?=APPURL?>?url=page/dashboard">admin</a></li>
                            <li><a class="dropdown-item" href="#">Cài đặt</a></li>
                            <li><a class="dropdown-item" href="<?=APPURL?>?url=user/logout">Đăng xuất</a></li>
                            <?php else: ?>
                            <li><a class="dropdown-item" href="#">Thông tin</a></li>
                            <li><a class="dropdown-item" href="<?= APPURL?>?url=order/tracking">Đơn hàng của bạn</a></li>
                            <li><a class="dropdown-item" href="#">Cài đặt</a></li>
                            <li><a class="dropdown-item" href="<?=APPURL?>?url=user/logout">Đăng xuất</a></li>
                            <?php endif; ?>
                            <?php else: ?>
                            <li><a class="dropdown-item" href="<?=APPURL?>?url=user/login">Đăng Nhập</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <!-- Right elements -->
            </div>
        </nav>
        <!-- Navbar -->