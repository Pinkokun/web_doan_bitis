<div class="p-6" style="margin-left: 30%;">
    <!-- Biểu đồ tỷ lệ trạng thái đơn hàng -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Tỷ lệ trạng thái đơn hàng</h2>
        <div class="chart-container" style="position: relative; height:300px; width:100%">
            <canvas id="chartDonHang"></canvas>
        </div>
        <div class="flex justify-center mt-3 space-x-4 text-sm">
            <span class="flex items-center text-yellow-500">
                <span class="w-3 h-3 bg-yellow-500 rounded-full mr-1"></span> Chờ xử lý
            </span>
            <span class="flex items-center text-green-500">
                <span class="w-3 h-3 bg-green-500 rounded-full mr-1"></span> Đã thanh toán
            </span>
            <span class="flex items-center text-red-500">
                <span class="w-3 h-3 bg-red-500 rounded-full mr-1"></span> Đã hủy
            </span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Hàm khởi tạo biểu đồ
        function initChart() {
            const ctx = document.getElementById('chartDonHang');
            if (!ctx) {
                console.error('Không tìm thấy canvas chartDonHang');
                return;
            }

            // Destroy chart cũ nếu tồn tại
            if (window.myChart) {
                window.myChart.destroy();
            }

            // Tạo biểu đồ mới
            window.myChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Chờ xử lý', 'Đã thanh toán', 'Đã hủy'],
                    datasets: [{
                        data: [
                            <?= $tyle_donhang['cho_xuly'] ?? 0 ?>,
                            <?= $tyle_donhang['da_thanhtoan'] ?? 0 ?>,
                            <?= $tyle_donhang['da_huy'] ?? 0 ?>
                        ],
                        backgroundColor: ['#facc15', '#22c55e', '#ef4444'],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 15
                    }]
                },
                options: { 
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { 
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true,
                        duration: 1000
                    },
                    cutout: '60%'
                }
            });
        }

        // Khởi tạo biểu đồ khi DOM ready
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
        });

        // Khởi tạo lại biểu đồ khi window load (dự phòng)
        window.addEventListener('load', function() {
            setTimeout(initChart, 100);
        });

        // Khởi tạo lại khi resize window
        window.addEventListener('resize', function() {
            setTimeout(initChart, 200);
        });
    </script>

    <!-- 5 đơn hàng mới nhất -->
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">5 đơn hàng mới nhất</h2>

        <?php if (!empty($donmoi)) : ?>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300 text-center">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">Mã đơn</th>
                            <th class="border p-2">Khách / Tài khoản</th>
                            <th class="border p-2">Tổng</th>
                            <th class="border p-2">Trạng thái</th>
                            <th class="border p-2">Ngày</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donmoi as $dh) : ?>
                            <tr class="hover:bg-gray-50">
                                <td class="border p-2"><?= $dh['order_id'] ?></td>
                                <td class="border p-2"><?= htmlspecialchars($dh['ten_khach']) ?></td>
                                <td class="border p-2 text-green-600 font-semibold">
                                    <?= number_format($dh['tong_tien']) ?> đ
                                </td>
                                <td class="border p-2">
                                    <?php
                                    if ($dh['status'] == 'pending') echo "<span class='px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm'>Chờ xử lý</span>";
                                    elseif ($dh['status'] == 'completed' || $dh['status'] == 'paid') echo "<span class='px-2 py-1 bg-green-100 text-green-800 rounded text-sm'>Đã thanh toán</span>";
                                    elseif ($dh['status'] == 'cancelled') echo "<span class='px-2 py-1 bg-red-100 text-red-800 rounded text-sm'>Đã hủy</span>";
                                    else echo "<span class='px-2 py-1 bg-gray-100 text-gray-800 rounded text-sm'>Không rõ</span>";
                                    ?>
                                </td>
                                <td class="border p-2"><?= date('d/m/Y H:i', strtotime($dh['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <p class="text-gray-500 italic text-center py-4">Chưa có đơn hàng</p>
        <?php endif; ?>
    </div>

    <!-- Debug thông tin (có thể xóa sau khi test) -->
    <div style="display: none;">
        Debug Chart Data: 
        Chờ xử lý: <?= $tyle_donhang['cho_xuly'] ?? 0 ?>,
        Đã thanh toán: <?= $tyle_donhang['da_thanhtoan'] ?? 0 ?>,
        Đã hủy: <?= $tyle_donhang['da_huy'] ?? 0 ?>
    </div>
</div>

<style>
.chart-container {
    min-height: 300px;
}
#chartDonHang {
    display: block;
    box-sizing: border-box;
}
</style>