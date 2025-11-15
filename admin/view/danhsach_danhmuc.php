<div class="container">
    <h2>Danh sách danh mục</h2>

    <a href="index.php?act=danhsach_danhmuc&action=add" class="add-btn">
        + Thêm mới danh mục
    </a>

    <div class="table-wrapper">
        <table class="category-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list as $dm): ?>
                <tr>
                    <td><?= $dm['id'] ?></td>
                    <td><?= htmlspecialchars($dm['ten_danhmuc']) ?></td>
                    <td><?= htmlspecialchars($dm['mota']) ?></td>
                    <td class="actions">
                        <a href="index.php?act=danhsach_danhmuc&action=edit&id=<?= $dm['id'] ?>" class="edit">
                            ✏️ Sửa
                        </a> |
                        <a href="index.php?act=danhsach_danhmuc&action=delete&id=<?= $dm['id'] ?>"
                           class="delete"
                           onclick="return confirm('Xác nhận xoá danh mục này?')">
                            🗑️ Xóa
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
                </div>