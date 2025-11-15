<link rel="stylesheet" href="../view/css/ds_donhang.css">

<div class="content">
    <h2 class="text-center text-danger">Danh sách đơn hàng</h2>

    <!-- Dropdown lọc trạng thái -->
    <form method="GET" action="index.php" class="mb-3">
        <input type="hidden" name="act" value="danhsach_donhang">
        <label><b>Lọc trạng thái:</b></label>
        <select name="status" onchange="this.form.submit()">
            <option value="" <?= empty($_GET['status']) ? 'selected' : '' ?>>Tất cả</option>
            <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
            <option value="paid" <?= ($_GET['status'] ?? '') == 'paid' ? 'selected' : '' ?>>Đã thanh toán</option>
            <option value="cancelled" <?= ($_GET['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
        </select>
    </form>

    <table class="table table-bordered">
        <thead class="table-secondary">
            <tr>
                <th>STT</th>
                <th>Tài khoản</th>
                <th>Địa chỉ</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Ngày đặt</th>
                <th>Tổng SL</th>
                <th>Tổng tiền</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $stt = 1;

            // Lọc trạng thái nếu có
            $filtered_orders = $orders;
            if (!empty($_GET['status'])) {
                $filtered_orders = array_filter($orders, function($o){
                    return $o['status'] == $_GET['status'];
                });
            }

            foreach ($filtered_orders as $order): ?>
            <tr>
                <td><?= $stt++ ?></td>
                <td><?= htmlspecialchars($order['username']) ?></td>
                <td><?= htmlspecialchars($order['address']) ?></td>
                <td><?= htmlspecialchars($order['email']) ?></td>
                <td><?= htmlspecialchars($order['phone']) ?></td>
                <td>
                    <?php 
                        if ($order['status'] == 'pending') echo "<span class='badge bg-warning'>Chờ xử lý</span>";
                        elseif ($order['status'] == 'paid') echo "<span class='badge bg-success'>Đã thanh toán</span>";
                        elseif ($order['status'] == 'cancelled') echo "<span class='badge bg-danger'>Đã hủy</span>";
                    ?>
                </td>
                <td><?= $order['payment_method']=='cod' ? 'Thanh toán khi nhận' : 'Online' ?></td>
                <td><?= date("H:i:s d/m/Y", strtotime($order['created_at'])) ?></td>
                <td><?= $order['total_products'] ?></td>
                <td><?= number_format($order['total_amount']) ?>đ</td>
                <td>
                    <!-- Xác nhận đơn hàng -->
                    <a class="btn btn-sm btn-primary" 
                       onclick="return confirm('Bạn có chắc muốn xác nhận đơn hàng này?');"
                       href="index.php?act=danhsach_donhang&action=update&id=<?= $order['transaction_id'] ?>&status=paid">
                       ✅ Xác nhận
                    </a>

                    <!-- Hủy đơn hàng -->
                    <a class="btn btn-sm btn-warning" 
                       onclick="return confirm('⚠️ Bạn có chắc muốn hủy đơn hàng này?');"
                       href="index.php?act=danhsach_donhang&action=update&id=<?= $order['transaction_id'] ?>&status=cancelled">
                       🚫 Hủy
                    </a>

                    <!-- Xóa đơn hàng -->
                    <a class="btn btn-sm btn-danger" 
                       onclick="return confirm('🗑️ Bạn có chắc muốn xóa đơn hàng này?');"
                       href="index.php?act=danhsach_donhang&action=delete&id=<?= $order['transaction_id'] ?>">
                       🗑️ Xóa
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if (empty($filtered_orders)): ?>
        <p class="text-center text-muted">Không có đơn hàng nào.</p>
    <?php endif; ?>
</div>
