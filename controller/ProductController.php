<?php
require_once "./model/ProductModel.php";
require_once "./model/CommentModel.php";

class ProductController
{
    public function detail($id)
    {
        // Khởi tạo session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $productModel = new ProductModel();
        $commentModel = new CommentModel();

        // Lấy thông tin sản phẩm
        $sp = $productModel->getProductById($id);
        
        if (!$sp) {
            die("Sản phẩm không tồn tại!");
        }



        // 🟢 Xử lý gửi bình luận
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
            if (isset($_SESSION['user'])) {
                $user_id = $_SESSION['user']['user_id'];
                $content = trim($_POST['content']);
                $rating = $_POST['rating'] ?? 5;

                if ($content !== '') {
                    $commentModel->addComment($id, $user_id, $content, $rating);
                    header("Location: index.php?act=chitietsanpham&id=$id");
                    exit;
                }
            }
        }

        // 🟢 Lấy danh sách bình luận - THÊM DEBUG CHI TIẾT
       
        $comments = $commentModel->getCommentsByProduct($id);

        // 🟢 Hiển thị view
        require "./view/pages/chitietsanpham.php";
    }
}