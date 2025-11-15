<h2 class="page-title-left">💬 Danh sách bình luận</h2>

<table class="table-comments">
    <thead>
        <tr>
            <th>ID</th>
            <th>Sản phẩm</th>
            <th>Người bình luận</th>
            <th>Nội dung</th>
            <th>Đánh giá (⭐)</th>
            <th>Ngày</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($list as $bl): ?>
        <tr>
            <td><?= $bl['review_id'] ?></td>
            <td><?= htmlspecialchars($bl['ten_sanpham'] ?? 'Không xác định') ?></td>
            <td><?= htmlspecialchars($bl['ten_nguoidung'] ?? 'Ẩn danh') ?></td>
            <td class="comment-text"><?= htmlspecialchars($bl['comment']) ?></td>
            <td><?= $bl['rating'] ?></td>
            <td><?= $bl['created_at'] ?></td>
            <td>
                <a href="index.php?act=danhsach_binhluan&action=delete&id=<?= $bl['review_id'] ?>"
                   class="btn-delete"
                   onclick="return confirm('Bạn có chắc muốn xoá bình luận này không?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
