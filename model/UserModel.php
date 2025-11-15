<?php
require_once __DIR__ . '/Database.php';

class UserModel extends Database
{
    // ✅ Đăng ký tài khoản mới
    public function register($full_name, $email, $password)
    {
        try {
            // Kiểm tra trùng email
            $check = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) {
                return "Email đã được sử dụng!";
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO users (full_name, email, password, role, created_at)
                    VALUES (?, ?, ?, 'user', NOW())";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$full_name, $email, $hashedPassword]);

            return true;
        } catch (PDOException $e) {
            error_log("Register Error: " . $e->getMessage());
            return false;
        }
    }

    // ✅ Đăng nhập bằng họ tên hoặc email
    public function loginByFullNameOrEmail($identifier, $password)
    {
        try {
            $sql = "SELECT * FROM users WHERE full_name = :identifier OR email = :identifier";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':identifier', $identifier);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                return $user;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            return false;
        }
    }

    // ✅ Lấy thông tin user theo ID
    public function getUserById($user_id)
    {
        try {
            $sql = "SELECT user_id, full_name, email, role, created_at FROM users WHERE user_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$user_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("getUserById Error: " . $e->getMessage());
            return null;
        }
    }

    // ✅ Cập nhật thông tin cá nhân
    public function updateProfile($user_id, $full_name, $email, $new_password = null)
    {
        try {
            if ($new_password) {
                $hashedPassword = password_hash($new_password, PASSWORD_BCRYPT);
                $sql = "UPDATE users SET full_name = ?, email = ?, password = ? WHERE user_id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$full_name, $email, $hashedPassword, $user_id]);
            } else {
                $sql = "UPDATE users SET full_name = ?, email = ? WHERE user_id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$full_name, $email, $user_id]);
            }
            return true;
        } catch (PDOException $e) {
            error_log("updateProfile Error: " . $e->getMessage());
            return false;
        }
    }

    // ✅ Kiểm tra tồn tại email (phục vụ quên mật khẩu / đăng ký)
    public function checkEmailExists($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
