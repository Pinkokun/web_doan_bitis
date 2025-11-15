<h2 class="page-title">👥 Danh sách tài khoản</h2>
<div class="btn-container">
    <a href="index.php?act=them_taikhoan" class="btn-add">+ Thêm tài khoản</a>
</div>

<div class="table-container">
    <table class="table-account">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $tk): ?>
            <tr>
                <td><?= $tk['user_id'] ?></td>
                <td><?= htmlspecialchars($tk['full_name']) ?></td>
                <td><?= htmlspecialchars($tk['email']) ?></td>
                <td>
                    <span class="role <?= strtolower($tk['role']) ?>">
                        <?= htmlspecialchars($tk['role']) ?>
                    </span>
                </td>
                <td>
                    <a href="index.php?act=sua_taikhoan&id=<?= $tk['user_id'] ?>" class="btn btn-edit">Sửa</a>
                    <a href="index.php?act=danhsach_taikhoan&action=delete&id=<?= $tk['user_id'] ?>" class="btn btn-delete" onclick="return confirm('Xác nhận xoá tài khoản này?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
