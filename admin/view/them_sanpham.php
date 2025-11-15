<h2 class="page-title">🛍️ Thêm mới sản phẩm</h2>
<div class="btn-container">
    <a href="index.php?act=danhsach_sanpham" class="btn-back">← Quay lại danh sách</a>
</div>

<form action="index.php?act=themsanpham" method="post" enctype="multipart/form-data" class="form-add-product">
    <div class="form-group">
        <label for="ten_sanpham">Tên sản phẩm:</label>
        <input type="text" name="ten_sanpham" id="ten_sanpham" required>
    </div>

    <div class="form-group">
        <label for="gia">Giá:</label>
        <input type="number" name="gia" id="gia" min="0" required>
    </div>

    <div class="form-group">
        <label for="giamgia">Giảm giá (%):</label>
        <input type="number" name="giamgia" id="giamgia" min="0" value="0">
    </div>

    <div class="form-group">
        <label for="mota">Mô tả:</label>
        <textarea name="mota" id="mota" rows="4"></textarea>
    </div>

    <div class="form-group">
        <label for="catalog_id">Danh mục:</label>
        <select name="catalog_id" id="catalog_id" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($list_danhmuc as $dm): ?>
                <option value="<?= $dm['id'] ?>"><?= htmlspecialchars($dm['ten_danhmuc']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="hinh">Hình ảnh:</label>
        <input type="file" name="hinh" id="hinh" accept="image/*">
    </div>

    <div class="form-actions">
        <input type="submit" name="them_sanpham" value="💾 Lưu sản phẩm" class="btn-submit">
    </div>
</form>

<?php if (isset($thongbao)) echo "<p class='message'>$thongbao</p>"; ?>
