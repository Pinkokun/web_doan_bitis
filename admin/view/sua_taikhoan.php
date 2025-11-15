<h2 class="title-edit">Sửa tài khoản</h2>
<a href="index.php?act=danhsach_taikhoan" class="back-link">← Quay lại</a>

<form method="post" action="index.php?act=sua_taikhoan&id=<?= $tk['user_id'] ?>" class="edit-form">
    <div class="form-group">
        <label>Họ tên:</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($tk['full_name']) ?>" required>
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($tk['email']) ?>" required>
    </div>

    <div class="form-group">
        <label>Mật khẩu (để trống nếu không đổi):</label>
        <input type="password" name="password">
    </div>

    <div class="form-group">
        <label>Điện thoại:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($tk['phone']) ?>">
    </div>

    <div class="form-group">
        <label>Địa chỉ:</label>
        <input type="text" name="address" value="<?= htmlspecialchars($tk['address']) ?>">
    </div>

    <div class="form-group">
        <label>Vai trò:</label>
        <select name="role">
            <option value="customer" <?= $tk['role']=='customer'?'selected':'' ?>>Khách hàng</option>
            <option value="mod" <?= $tk['role']=='mod'?'selected':'' ?>>Mod</option>
            <option value="admin" <?= $tk['role']=='admin'?'selected':'' ?>>Admin</option>
        </select>
    </div>

    <button type="submit" name="capnhat_taikhoan" class="btn-update">Cập nhật</button>
</form>
