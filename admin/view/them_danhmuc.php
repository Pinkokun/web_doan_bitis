<h2 class="title">➕ Thêm mới danh mục</h2>
<a href="index.php?act=danhsach_danhmuc" class="btn-back">← Quay lại danh sách</a>

<form action="index.php?act=danhsach_danhmuc&action=add" method="post" class="form-add-category">
    <div class="form-group">
        <label for="ten_danhmuc">Tên danh mục:</label>
        <input type="text" name="ten_danhmuc" id="ten_danhmuc" required>
    </div>

    <div class="form-group">
        <label for="mota">Mô tả:</label>
        <textarea name="mota" id="mota" rows="4"></textarea>
    </div>

    <button type="submit" name="them_danhmuc" class="btn btn-primary">💾 Lưu danh mục</button>
</form>

<?php if (isset($thongbao)) echo "<p class='message'>$thongbao</p>"; ?>
