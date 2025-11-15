<?php
session_start();

// ✅ Nếu chưa đăng nhập và không phải đang ở trang login → chuyển về login
if (!isset($_SESSION['admin']) && (!isset($_GET['act']) || $_GET['act'] !== 'admin_login')) {
    header("Location: index.php?act=admin_login");
    exit;
}

// ✅ Nạp các file model & controller cần thiết
require_once __DIR__ . "/model/database.php";
require_once __DIR__ . "/controller/OrderController.php";
require_once "model/pdo.php";
require_once "model/danhmuc.php";
require_once "model/sanpham.php";
require_once "model/taikhoan.php";
require_once "model/binhluan.php";
require_once "model/thongke.php";
// require_once "model/dashboard.php";

if (isset($_GET['act'])) {
    switch ($_GET['act']) {

        /* ------------------ ĐĂNG NHẬP ADMIN ------------------ */
        case 'admin_login':
            include "admin_login.php";
            break;

        case 'handle_login':
            if (isset($_POST['login_admin'])) {
                $email = $_POST['email'];
                $password = $_POST['password'];

                // Kiểm tra tài khoản admin
                $tk = check_admin_login($email, $password);
                if ($tk) {
                    $_SESSION['admin'] = $tk;
                    echo "<script>alert('Đăng nhập thành công!'); window.location='index.php?act=dashboard';</script>";
                    exit;
                } else {
                    $error = "Sai email hoặc mật khẩu!";
                    include "admin_login.php";
                }
            }
            break;

        case 'logout':
            session_destroy();
            echo "<script>alert('Đã đăng xuất!'); window.location='index.php?act=admin_login';</script>";
            exit;
            break;

        /* ------------------ DASHBOARD ------------------ */
        case 'dashboard':
            include "view/header.php";
            $tongquan = get_tongquan();
            $tyle_donhang = get_tyle_donhang();
            $donmoi = get_5_donhang_moinhat();
            include "view/dashboard.php";
            break;

        /* ------------------ DANH MỤC ------------------ */
        case 'danhsach_danhmuc':
            include "view/header.php";
            if (isset($_GET['action']) && $_GET['action'] == 'add') {
                if (isset($_POST['them_danhmuc'])) {
                    $ten_danhmuc = $_POST['ten_danhmuc'];
                    $mota = $_POST['mota'] ?? '';

                    if (!empty($ten_danhmuc)) {
                        insert_danhmuc($ten_danhmuc, $mota);
                        echo "<script>alert('✅ Thêm danh mục thành công!'); window.location='index.php?act=danhsach_danhmuc';</script>";
                    } else {
                        $thongbao = "⚠️ Vui lòng nhập tên danh mục!";
                    }
                }
                include "view/them_danhmuc.php";
            } elseif (isset($_GET['action']) && $_GET['action'] == 'edit') {
                $id = $_GET['id'];
                $danhmuc = get_danhmuc_by_id($id);

                if (!$danhmuc) {
                    echo "<script>alert('Không tìm thấy danh mục!'); window.location='index.php?act=danhsach_danhmuc';</script>";
                    exit;
                }

                if (isset($_POST['capnhat_danhmuc'])) {
                    $ten_danhmuc = $_POST['ten_danhmuc'];
                    $mota = $_POST['mota'] ?? '';
                    update_danhmuc($id, $ten_danhmuc, $mota);
                    echo "<script>alert('✅ Cập nhật thành công!'); window.location='index.php?act=danhsach_danhmuc';</script>";
                }
                include "view/sua_danhmuc.php";
            } elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
                $id = $_GET['id'];
                delete_danhmuc($id);
                echo "<script>alert('🗑️ Xóa danh mục thành công!'); window.location='index.php?act=danhsach_danhmuc';</script>";
            } else {
                $list = get_all_danhmuc();
                include "view/danhsach_danhmuc.php";
            }
            break;

        /* ------------------ SẢN PHẨM ------------------ */
case 'danhsach_sanpham':
    include "view/header.php";
    if (isset($_GET['action']) && $_GET['action'] == 'delete') {
        $id = $_GET['id'];
        delete_sanpham($id);
        echo "<script>alert('🗑️ Xóa sản phẩm thành công!'); window.location='index.php?act=danhsach_sanpham';</script>";
    } else {
        $list = get_all_sanpham();
        include "view/danhsach_sanpham.php";
    }
    include "view/footer.php";
    break;

case 'themsanpham':
    include "view/header.php";
    $list_danhmuc = get_all_danhmuc();

    if (isset($_POST['them_sanpham'])) {
        $ten = $_POST['ten_sanpham'];
        $gia = $_POST['gia'];
        $giamgia = $_POST['giamgia'];
        $mota = $_POST['mota'];
        $catalog_id = $_POST['catalog_id'];

        $hinh = "";
        if (isset($_FILES['hinh']) && $_FILES['hinh']['name'] != "") {
            $target_dir = "../uploads/";
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $hinh = basename($_FILES["hinh"]["name"]);
            $target_file = $target_dir . $hinh;
            move_uploaded_file($_FILES["hinh"]["tmp_name"], $target_file);
        }

        if (!empty($ten) && !empty($gia)) {
            insert_sanpham($ten, $gia, $giamgia, $hinh, $mota, $catalog_id);
            echo "<script>alert('✅ Thêm sản phẩm thành công!'); window.location='index.php?act=danhsach_sanpham';</script>";
        } else {
            $thongbao = "⚠️ Vui lòng nhập đầy đủ thông tin sản phẩm!";
        }
    }

    include "view/them_sanpham.php";
    break;  // ✅ THÊM BREAK Ở ĐÂY

case 'suasanpham':
    include "view/header.php";

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sp = get_sanpham_by_id($id);
        $list_danhmuc = get_all_danhmuc();

        if (!$sp) {
            echo "<script>alert('❌ Không tìm thấy sản phẩm!'); window.location='index.php?act=danhsach_sanpham';</script>";
            exit;
        }

        if (isset($_POST['capnhat_sanpham'])) {
            $ten = $_POST['ten_sanpham'];
            $gia = $_POST['gia'];
            $giamgia = $_POST['giamgia'];
            $mota = $_POST['mota'];
            $catalog_id = $_POST['catalog_id'];

            // Xử lý upload hình
            $hinh = $_FILES['hinh']['name'] ?? '';
            if (!empty($hinh)) {
                $target_dir = "../uploads/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                move_uploaded_file($_FILES["hinh"]["tmp_name"], $target_dir . $hinh);
            } else {
                $hinh = $sp['image_main']; // Giữ hình cũ nếu không chọn mới
            }

            update_sanpham($id, $ten, $gia, $giamgia, $hinh, $mota, $catalog_id);
            echo "<script>alert('✅ Cập nhật sản phẩm thành công!'); window.location='index.php?act=danhsach_sanpham';</script>";
        }
    }

    include "view/sua_sanpham.php";
    break;

            

        /* ------------------ TÀI KHOẢN ------------------ */
        case 'danhsach_taikhoan':
            include "view/header.php";
            if (isset($_GET['action']) && $_GET['action'] == 'delete') {
                $id = $_GET['id'];
                delete_taikhoan($id);
                echo "<script>alert('🗑️ Xóa tài khoản thành công!'); window.location='index.php?act=danhsach_taikhoan';</script>";
            } else {
                $list = get_all_taikhoan();
                include "view/danhsach_taikhoan.php";
            }
            break;

        case 'them_taikhoan':
            include "view/header.php";
            if (isset($_POST['them_taikhoan'])) {
                $full_name = $_POST['full_name'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $role = $_POST['role'] ?? 0;

                if (!empty($full_name) && !empty($email) && !empty($password)) {
                    insert_taikhoan($full_name, $password, $email, $role);
                    echo "<script>alert('✅ Thêm tài khoản thành công!'); window.location='index.php?act=danhsach_taikhoan';</script>";
                } else {
                    $thongbao = "⚠️ Vui lòng điền đầy đủ thông tin!";
                }
            }
            include "view/them_taikhoan.php";
            break;

        case 'sua_taikhoan':
            include "view/header.php";
            $id = $_GET['id'];
            $user = get_taikhoan_by_id($id);
            $tk = $user;

            if (!$user) {
                echo "<script>alert('❌ Không tìm thấy tài khoản!'); window.location='index.php?act=danhsach_taikhoan';</script>";
                exit;
            }

            if (isset($_POST['capnhat_taikhoan'])) {
                $full_name = $_POST['full_name'];
                $email = $_POST['email'];
                $password = !empty($_POST['password']) ? $_POST['password'] : null;
                $role = $_POST['role'] ?? 0;

                // Lấy thông tin hiện tại để giữ nguyên phone và address
                $current_phone = $user['phone'] ?? null;
                $current_address = $user['address'] ?? null;

                // SỬA: Thêm phone và address vào lời gọi hàm
                update_taikhoan($id, $full_name, $password, $email, $role, $current_phone, $current_address);
                echo "<script>alert('✅ Cập nhật tài khoản thành công!'); window.location='index.php?act=danhsach_taikhoan';</script>";
            }
            include "view/sua_taikhoan.php";
            break;

        /* ------------------ BÌNH LUẬN ------------------ */
        case 'danhsach_binhluan':
            include "view/header.php";
            if (isset($_GET['action']) && $_GET['action'] == 'delete') {
                $id = $_GET['id'];
                delete_binhluan($id);
                echo "<script>alert('🗑️ Xóa bình luận thành công!'); window.location='index.php?act=danhsach_binhluan';</script>";
            } else {
                $list = get_all_binhluan();
                include "view/danhsach_binhluan.php";
            }
            break;

        /* ------------------ THỐNG KÊ ------------------ */
        case 'thongke':
            include "view/header.php";
            $tong = get_thongke_tong();
            $tk_danhmuc = get_thongke_theodanhmuc();
            include "view/thongke.php";
            break;

        /* ------------------ ĐƠN HÀNG ------------------ */
        case 'danhsach_donhang':
            include "view/header.php";
            require_once "controller/OrderController.php";
            require_once "model/OrderModel.php";

            $conn = pdo_get_connection(); // Hàm kết nối từ pdo.php

            $orderController = new OrderController($conn);

            // Xử lý các action
            if (isset($_GET['action'])) {

                $id = $_GET['id'];

                switch ($_GET['action']) {
                    case 'update':
                        $new_status = $_GET['status'] ?? '';
                        if ($new_status == 'paid' || $new_status == 'cancelled') {
                            $orderController->updateStatus($id, $new_status);
                            $msg = $new_status == 'paid' ? "✅ Xác nhận thành công!" : "❌ Đơn hàng đã bị hủy!";
                            echo "<script>alert('$msg'); window.location='index.php?act=danhsach_donhang';</script>";
                        }
                        break;

                    case 'delete':
                        $orderController->delete($id);
                        echo "<script>alert('🗑️ Xóa đơn hàng thành công!'); window.location='index.php?act=danhsach_donhang';</script>";
                        break;
                }
            } else {
                // Hiển thị danh sách
                $orderController->index();
            }
            break;

        default:
             // Nếu có session admin nhưng act không hợp lệ → chuyển đến dashboard
            header("Location: index.php?act=dashboard");
            exit;
            break;
    }
} else {
    // Nếu không có tham số act → chuyển đến dashboard
    header("Location: index.php?act=dashboard");
    exit;
}

// include "view/footer.php";
