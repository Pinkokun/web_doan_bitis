<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 🛒 Thêm vào giỏ hàng
if (isset($_GET['action']) && $_GET['action'] === 'add') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $image = $_POST['image'];
    $quantity = (int)($_POST['quantity'] ?? 1);

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity
        ];
    }

    header("Location: index.php?act=giohang");
    exit;
}

// ⚡ Mua ngay → Thêm và chuyển sang thanh toán
if (isset($_GET['action']) && $_GET['action'] === 'buynow') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $image = $_POST['image'];
    $quantity = (int)($_POST['quantity'] ?? 1);

    // Xóa giỏ hàng cũ và chỉ giữ sản phẩm mua ngay
    $_SESSION['cart'] = [];
    
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'image' => $image,
        'quantity' => $quantity
    ];

    // Chuyển thẳng đến trang checkout
    header("Location: index.php?act=checkout");
    exit;
}

// 🗑️ Xóa sản phẩm khỏi giỏ hàng
if (isset($_GET['action']) && $_GET['action'] === 'remove') {
    $id = $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: index.php?act=giohang");
    exit;
}

// 🔄 Cập nhật số lượng
if (isset($_GET['action']) && $_GET['action'] === 'update') {
    $id = $_POST['id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {
        $_SESSION['cart'][$id]['quantity'] = $quantity;
    }
    
    header("Location: index.php?act=giohang");
    exit;
}

// 🗑️ Xóa toàn bộ giỏ hàng
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['cart'] = [];
    header("Location: index.php?act=giohang");
    exit;
}
?>