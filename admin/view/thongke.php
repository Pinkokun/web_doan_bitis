<div class="thongke-container">
    <h1 class="thongke-title">
        📊 Thống kê sản phẩm & doanh thu theo danh mục
    </h1>

    <!-- Thẻ thống kê tổng quan -->
    <div class="thongke-cards">
        <div class="card blue">
            <p class="card-number"><?= $tong['tong_donhang'] ?? 0 ?></p>
            <p>Tổng đơn hàng</p>
        </div>
        <div class="card green">
            <p class="card-number"><?= number_format($tong['tong_doanhthu'] ?? 0) ?> đ</p>
            <p>Tổng doanh thu</p>
        </div>
        <div class="card yellow">
            <p class="card-number"><?= count($tk_danhmuc ?? []) ?></p>
            <p>Số danh mục</p>
        </div>
    </div>

    <!-- Bảng thống kê -->
    <div class="thongke-table-container">
        <h2 class="table-title">Bảng thống kê theo danh mục</h2>

        <table class="thongke-table">
            <thead>
                <tr>
                    <th>Danh mục</th>
                    <th>Số sản phẩm</th>
                    <th>Tổng doanh thu (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tk_danhmuc)) : ?>
                    <?php foreach ($tk_danhmuc as $row) : ?>
                        <tr>
                            <td><?= htmlspecialchars($row['ten_danhmuc'] ?? 'Không rõ') ?></td>
                            <td><?= $row['so_sanpham'] ?? 0 ?></td>
                            <td class="doanhthu"><?= number_format($row['doanhthu'] ?? 0) ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="3" class="no-data">Chưa có dữ liệu thống kê.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Biểu đồ doanh thu -->
    <div class="thongke-chart-container">
        <h2 class="chart-title">Biểu đồ doanh thu theo danh mục</h2>
        <canvas id="chartDoanhThu" height="120"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartDoanhThu');

    const labels = <?= json_encode(array_column($tk_danhmuc ?? [], 'ten_danhmuc')) ?>;
    const data = <?= json_encode(array_column($tk_danhmuc ?? [], 'doanhthu')) ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: data,
                backgroundColor: '#3b82f6',
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: value => value.toLocaleString() + ' đ' }
                }
            }
        }
    });
</script>
