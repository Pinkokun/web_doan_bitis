<div class="container">
    <h2>Danh sách sản phẩm</h2>

    <a href="index.php?act=themsanpham" class="add-btn">+ Thêm mới sản phẩm</a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Giảm giá</th>
                    <th>Hình ảnh</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list as $sp): ?>
                <tr>
                    <td><?= $sp['id'] ?></td>
                    <td><?= htmlspecialchars($sp['ten_sanpham']) ?></td>
                    <td><?= htmlspecialchars($sp['ten_danhmuc']) ?></td>
                    <td class="text-green"><?= number_format($sp['gia'], 0, ',', '.') ?>₫</td>
                    <td class="text-red"><?= number_format($sp['giam_gia'], 0, ',', '.') ?>₫</td>
                    <td>
                        <?php if (!empty($sp['hinh'])): ?>
                            <img src="view/uploads/<?= htmlspecialchars($sp['hinh']) ?>" alt="Ảnh sản phẩm" class="product-img">
                        <?php else: ?>
                            <em class="text-gray">Không có hình</em>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="index.php?act=suasanpham&id=<?= $sp['id'] ?>" class="edit">✏️ Sửa</a> |
                        <a href="index.php?act=danhsach_sanpham&action=delete&id=<?= $sp['id'] ?>"
                           class="delete"
                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">🗑️ Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
