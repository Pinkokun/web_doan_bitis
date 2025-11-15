<h2>Sửa danh mục</h2>
<a href="index.php?act=danhsach_danhmuc">← Quay lại danh sách</a>

<form action="index.php?act=danhsach_danhmuc&action=edit&id=<?= $danhmuc['catalog_id'] ?>" method="post" style="margin-top:20px;">
    <label for="ten_danhmuc">Tên danh mục:</label><br>
    <input type="text" name="ten_danhmuc" id="ten_danhmuc" value="<?= htmlspecialchars($danhmuc['name']) ?>" required><br><br>

    <label for="mota">Mô tả:</label><br>
    <textarea name="mota" id="mota" rows="4" cols="40"><?= htmlspecialchars($danhmuc['description']) ?></textarea><br><br>

    <input type="submit" name="capnhat_danhmuc" value="Cập nhật">
</form>
