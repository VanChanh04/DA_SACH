<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="<?=APPURL?>/Css/style.css">
    <link rel="stylesheet" href="<?=APPURL?>/Css/bootstrap.min.css">
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    display: flex;
}
    </style>
</head>
<body>
<div class="container1">
        <div class="sidebar">
            <h2>Admin Dashboard</h2>
            <ul>
                <li><a href="<?=APPURL?>?url=page/dashboard">Tổng quan</a></li>
                <li><a href="<?=APPURL?>?url=page/adminClient">Quản lý người dùng</a></li>
                <li><a href="<?=APPURL?>?url=page/adminCategories">Quản lý danh mục</a></li>
                <li><a href="<?=APPURL?>?url=page/adminProduct">Quản lý sản phẩm</a></li>
                <li><a href="<?=APPURL?>?url=page/adminOrder">Quản lý đơn hàng</a></li>
                <li><a href="#">Cài đặt</a></li>
            </ul>
        </div>

        <div class="main-content">
            <header>
                <h1>Tổng quan</h1>
                <div class="dropdown">
                    <a class="dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdownMenuAvatar" role="button" data-toggle="dropdown" aria-expanded="false">
                        <img src="../Upload/icon-user.png" class="rounded-circle" height="25" alt="Black and White Portrait of a Man" loading="lazy" />
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuAvatar">
                        <li><a class="dropdown-item" href="#">Thông tin</a></li>
                        <li><a class="dropdown-item" href="#">Cài đặt</a></li>
                        <li><a class="dropdown-item" href="#">Đăng xuất</a></li>
                    </ul>
                </div>
            </header>