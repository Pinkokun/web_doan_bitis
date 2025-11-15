<?php
require_once "../model/ProductModel.php";

$productModel = new ProductModel();
$list = $productModel->getProductsByCatalog(2, 8); // 2 = Giày Nam
?>

<!-- CSS -->
<link rel="stylesheet" href="../view/css/style.css">

<!-- Banner -->
<div class="banner-slider">
    <div class="slides">
        <img src="../view/images/banner/ads_7.jpg" class="slide active" alt="Banner 1">
        <img src="../view/images/banner/ads_5.jpg" class="slide" alt="Banner 2">
        <img src="../view/images/banner/ads_6.png" class="slide" alt="Banner 3">
    </div>
    <button class="prev" onclick="changeSlide(-1)">&#10094;</button>
    <button class="next" onclick="changeSlide(1)">&#10095;</button>
    <div class="dots">
        <span class="dot active" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
    </div>
</div>

<!-- Sản phẩm Giày Nam -->
<div class="related-section">
    <h2 class="related-title">GIÀY NAM</h2>

    <div class="related-grid">
        <?php if (!empty($list)) { ?>
            <?php foreach ($list as $sp) { ?>
                <div class="related-card">
                    <img src="../view/images/products/<?= htmlspecialchars($sp['image_main']) ?>" 
                         alt="<?= htmlspecialchars($sp['name']) ?>">
                    <div class="product-name"><?= htmlspecialchars($sp['name']) ?></div>
                    <div class="product-price">
                        <span class="new-price"><?= number_format($sp['price'], 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="product-discount">
                        Giảm: <?= number_format($sp['discount'], 0, ',', '.') ?>đ
                    </div>
                    <a href="index.php?act=chitietsanpham&id=<?= $sp['product_id'] ?>" class="btn-view">
                        Xem chi tiết
                    </a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p>Không có sản phẩm nào trong danh mục này.</p>
        <?php } ?>
    </div>
</div>
