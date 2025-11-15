<?php
session_start(); 
include "../view/pages/header.php"; 
require_once "UserController.php";
require_once "../model/UserModel.php";
$userController = new UserController(); // ✅ tạo đối tượng controller
?>

<?php

require_once "../model/ProductModel.php";
if (isset($_GET['act'])) {
    switch ($_GET['act']) {
        case 'gioithieu':
            include "../view/pages/gioithieu.php";
            break;
        case 'lienhe':
            include "../view/pages/lienhe.php";
            break;
        case 'giohang':
            include "../view/pages/giohang.php";
            break;
        case 'qa':
            include "../view/pages/qa.php";
            break;
        case 'checkout':
            include "../view/pages/checkout.php";
            break;
        case 'success':
            include "../view/pages/success.php";
            break;
        case 'donhang':
            include "../view/pages/donhang.php";
            break;
        case 'chitiet_donhang':
            include "../view/pages/chitiet_donhang.php";
            break;       
        case 'login':
            include "../view/pages/login.php";
            break;
        case 'register':
            include "../view/pages/register.php";
            break;
            case 'profile':
            $userController->showProfile();
            break;
            case 'logout':
            $userController = new UserController();
            $userController->handleLogout();
            break;
        // Giày nam
        case 'giaynam':
            include "../view/pages/giaynam.php";
            break;
        case 'chitietsanpham':
            if (isset($_GET['id'])) {
                $productModel = new ProductModel();
                require_once "../model/CommentModel.php";  // ✅ thêm dòng này
                $commentModel = new CommentModel();        // ✅ khởi tạo model bình luận
                $id = $_GET['id'];                         // ✅ lấy id sản phẩm
                // Lấy chi tiết sản phẩm
                $sp = $productModel->getProductById($id);
                // Lấy danh sách bình luận
                $comments = $commentModel->getCommentsByProduct($id); // ✅ thêm dòng này
                include "../view/pages/chitietsanpham_giaynam.php"; // ✅ view cần dùng biến $comments
            } else {
                echo "<p>Không tìm thấy sản phẩm!</p>";
            }
            break;

        // Giày nữ
        case 'giaynu':
            include "../view/pages/giaynu.php";
            break;
        case 'chitietsanpham_giaynu':
            if (isset($_GET['id'])) {
                $productModel = new ProductModel();
                require_once "../model/CommentModel.php";  // ✅ thêm dòng này
                $commentModel = new CommentModel();        // ✅ khởi tạo model bình luận
                $id = $_GET['id'];                         // ✅ lấy id sản phẩm
                // Lấy chi tiết sản phẩm
                $sp = $productModel->getProductById($id);
                // Lấy danh sách bình luận
                $comments = $commentModel->getCommentsByProduct($id); // ✅ thêm dòng này
                include "../view/pages/chitietsanpham_giaynu.php"; // ✅ view cần dùng biến $comments
            } else {
                echo "<p>Không tìm thấy sản phẩm!</p>";
            }
            break;
        
        // Giày trẻ em
        case 'giaytreem':
            include "../view/pages/giaytreem.php";
            break;
        case 'chitietsanpham_giaytreem':
            if (isset($_GET['id'])) {
                $productModel = new ProductModel();
                require_once "../model/CommentModel.php";  // ✅ thêm dòng này
                $commentModel = new CommentModel();        // ✅ khởi tạo model bình luận
                $id = $_GET['id'];                         // ✅ lấy id sản phẩm
                // Lấy chi tiết sản phẩm
                $sp = $productModel->getProductById($id);
                // Lấy danh sách bình luận
                $comments = $commentModel->getCommentsByProduct($id); // ✅ thêm dòng này
                include "../view/pages/chitietsanpham_giaytreem.php"; // ✅ view cần dùng biến $comments
            } else {
                echo "<p>Không tìm thấy sản phẩm!</p>";
            }
            break;
        // Phụ kiện
        case 'phukien':
            include "../view/pages/phukien.php";
            break;
        case 'chitietsanpham_phukien':
            if (isset($_GET['id'])) {
                $productModel = new ProductModel();
                require_once "../model/CommentModel.php";  // ✅ thêm dòng này
                $commentModel = new CommentModel();        // ✅ khởi tạo model bình luận
                $id = $_GET['id'];                         // ✅ lấy id sản phẩm
                // Lấy chi tiết sản phẩm
                $sp = $productModel->getProductById($id);
                // Lấy danh sách bình luận
                $comments = $commentModel->getCommentsByProduct($id); // ✅ thêm dòng này
                include "../view/pages/chitietsanpham_phukien.php"; // ✅ view cần dùng biến $comments
            } else {
                echo "<p>Không tìm thấy sản phẩm!</p>";
            }
            break;
        default:
            include "../view/pages/home.php";
            break;
    }
} else {
    include "../view/pages/home.php";
}


?>


<?php include "../view/pages/footer.php"; ?>