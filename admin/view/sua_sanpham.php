<h2 class="title-page">✏️ Sửa sản phẩm</h2>
<a href="index.php?act=danhsach_sanpham" class="back-link">← Quay lại danh sách</a>

<div class="form-container">
    <form action="index.php?act=suasanpham&id=<?= $sp['product_id'] ?>" method="post" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="ten_sanpham">Tên sản phẩm:</label>
            <input type="text" name="ten_sanpham" id="ten_sanpham" value="<?= htmlspecialchars($sp['name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="gia">Giá:</label>
            <input type="number" name="gia" id="gia" value="<?= $sp['price'] ?>" min="0" required>
        </div>

        <div class="form-group">
            <label for="giamgia">Giảm giá:</label>
            <input type="number" name="giamgia" id="giamgia" value="<?= $sp['discount'] ?>" min="0">
        </div>

        <div class="form-group">
            <label for="mota">Mô tả:</label>
            <textarea name="mota" id="mota" rows="4"><?= htmlspecialchars($sp['description']) ?></textarea>
        </div>

        <!-- <div class="form-group">
            <label for="catalog_id">Danh mục:</label>
            <select name="catalog_id" id="catalog_id" required>
                <?php foreach ($list_danhmuc as $dm): ?>
                    <option value="<?= $dm['catalog_id'] ?>" <?= $dm['catalog_id'] == $sp['catalog_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dm['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div> -->

        <div class="form-group">
            <label>Hình hiện tại:</label><br>
            <?php if (!empty($sp['image_main'])): ?>
                <img src="../uploads/<?= htmlspecialchars($sp['image_main']) ?>" class="preview-img">
            <?php endif; ?>
            <input type="file" name="hinh" accept="image/*">
        </div>

        <div class="form-group">
            <button type="submit" name="capnhat_sanpham" class="btn-submit">💾 Cập nhật sản phẩm</button>
        </div>

    </form>
</div>
