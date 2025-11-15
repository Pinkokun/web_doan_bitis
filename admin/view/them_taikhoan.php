<h2 class="page-title">➕ Thêm tài khoản mới</h2>
<div class="btn-container">
    <a href="index.php?act=danhsach_taikhoan" class="btn-back">← Quay lại</a>
</div>

<form method="post" action="index.php?act=them_taikhoan" class="form-add-account">
    <div class="form-group">
        <label>Họ tên:</label>
        <input type="text" name="full_name" required>
    </div>

    <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>

    <div class="form-group">
        <label>Mật khẩu:</label>
        <input type="password" name="password" required>
    </div>

    <div class="form-group">
        <label>Điện thoại:</label>
        <input type="text" name="phone">
    </div>

    <div class="form-group">
        <label>Địa chỉ:</label>
        <input type="text" name="address">
    </div>

    <div class="form-group">
        <label>Vai trò:</label>
        <select name="role">
            <option value="customer">Khách hàng</option>
            <option value="mod">Mod</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <div class="form-actions">
        <input type="submit" name="them_taikhoan" value="Thêm mới" class="btn-submit">
    </div>
</form>
