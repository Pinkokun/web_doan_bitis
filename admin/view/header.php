<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị Admin</title>
    <link rel="stylesheet" href="view/css/dashboard.css">
    <link rel="stylesheet" href="view/css/admin.css">
    <link rel="stylesheet" href="view/css/ds_donhang.css">
    <link rel="stylesheet" href="view/css/ds_danhmuc.css">
    <link rel="stylesheet" href="view/css/ds_sanpham.css">
    <link rel="stylesheet" href="view/css/ds_binhluan.css">
    <link rel="stylesheet" href="view/css/them_danhmuc.css">
    <link rel="stylesheet" href="view/css/them_taikhoan.css">
    <link rel="stylesheet" href="view/css/them_sanpham.css">
    <link rel="stylesheet" href="view/css/ds_taikhoan.css">
    <link rel="stylesheet" href="view/css/suataikhoan.css">
    <link rel="stylesheet" href="view/css/sua_sanpham.css">
    <link rel="stylesheet" href="view/css/thongke.css">
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="logo">🧩 Bitis Admin</div>
        <div class="admin-info">
            <span>Xin chào, Admin</span>
            <a href="index.php?act=logout" class="logout-btn">Đăng xuất</a>
        </div>
    </header>

    <!-- MAIN LAYOUT -->
    <div class="main-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h3>MENU</h3>
            <nav>
            <a href="index.php?act=dashboard" class="active">🏠 Trang chủ</a>
            <a href="index.php?act=danhsach_danhmuc">📦 Danh sách danh mục</a>
            <a href="index.php?act=danhsach_danhmuc&action=add">➕ Thêm danh mục</a>
            <a href="index.php?act=danhsach_sanpham">🛍️ Danh sách sản phẩm</a>
            <a href="index.php?act=themsanpham">➕ Thêm sản phẩm</a>
            <a href="index.php?act=danhsach_taikhoan">👥 Tài khoản</a>
            <a href="index.php?act=danhsach_binhluan">💬 Bình luận</a>
            <a href="index.php?act=thongke">📊 Thống kê</a>
            <a href="index.php?act=danhsach_donhang">🧾 Đơn hàng</a>
            <!-- <a href="../index.php">↩️ Trở về trang chính</a> -->
            </nav>
        </aside>
    


