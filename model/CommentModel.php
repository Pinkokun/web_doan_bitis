<?php
require_once __DIR__ . "/database.php";


class CommentModel extends Database
{
    public function getCommentsByProduct($product_id)
    {
        try {
            // DEBUG: Kiểm tra kết nối
            if (!$this->conn) {
                echo "<!-- DEBUG: Database connection is NULL -->";
                return [];
            }

            // SỬ DỤNG CODE GIỐNG test_direct.php (đã hoạt động)
            $sql = "SELECT r.review_id, r.rating, r.comment AS content, r.created_at, u.full_name AS username
                    FROM reviews r 
                    JOIN users u ON r.user_id = u.user_id 
                    WHERE r.product_id = ?";


            $stmt = $this->conn->prepare($sql);

            // Dùng execute với array parameter (giống test_direct.php)
            $execute_result = $stmt->execute([$product_id]);

            if (!$execute_result) {
                $error_info = $stmt->errorInfo();
            }

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);


            if (!empty($result)) {
                echo "<!-- DEBUG: SUCCESS - Found " . count($result) . " comments -->";
                foreach ($result as $comment) {
                    echo "<!-- DEBUG Comment: " . $comment['username'] . " - " . $comment['content'] . " -->";
                }
            } else {
                echo "<!-- DEBUG: No comments found -->";
            }

            return $result;
        } catch (PDOException $e) {
            echo "<!-- DEBUG: PDO Exception: " . $e->getMessage() . " -->";
            return [];
        }
    }

    public function addComment($product_id, $user_id, $content, $rating = 5)
    {
        try {
            $sql = "INSERT INTO reviews (product_id, user_id, rating, comment, created_at)
                    VALUES (?, ?, ?, ?, NOW())";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$product_id, $user_id, $rating, $content]);
        } catch (PDOException $e) {
            echo "<!-- DEBUG: INSERT ERROR: " . $e->getMessage() . " -->";
            return false;
        }
    }
}
