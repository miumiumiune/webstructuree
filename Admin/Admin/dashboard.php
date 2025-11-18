<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include('head.php') ?>
<body>
    <div id="wrapper">
        <?php include('head_top.php') ?>
        <?php include('head_nav.php') ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <!-- Tiêu đề trang -->
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Bảng Điều Khiển Hệ Thống</h1>
                        <h1 class="page-subhead-line">Tổng quan các chỉ số chính về hoạt động của hệ thống.</h1>
                    </div>
                </div>

                <!-- Dòng thống kê tổng quan -->
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="panel panel-primary text-center">
                            <div class="panel-body">
                                <h3>15,432</h3>
                                <p>Lượt truy cập hôm nay</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="panel panel-success text-center">
                            <div class="panel-body">
                                <h3>1,245</h3>
                                <p>Tổng số đơn hàng</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="panel panel-info text-center">
                            <div class="panel-body">
                                <h3>875</h3>
                                <p>Tổng số khách hàng</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="panel panel-warning text-center">
                            <div class="panel-body">
                                <h3>₫1.240.000.000</h3>
                                <p>Tổng doanh thu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biểu đồ doanh thu -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Biểu Đồ Tăng Trưởng Doanh Thu (6 tháng gần nhất)
                            </div>
                            <div class="panel-body">
                                <canvas id="revenueChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- /.page-inner -->
        </div> <!-- /.page-wrapper -->
    </div> <!-- /.wrapper -->
    <?php include('footer.php') ?>

    <!-- Thư viện biểu đồ Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6'],
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: [150000000, 180000000, 210000000, 250000000, 290000000, 320000000],
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        ticks: {
                            callback: function(value) {
                                return '₫' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
