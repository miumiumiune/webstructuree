<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include ('head.php')?>
<body>
    <div id="wrapper">
        <?php include ('head_top.php')?>
        <?php include('head_nav.php')?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line text-danger">CẢNH BÁO LỖI HỆ THỐNG</h1>
                        <h1 class="page-subhead-line">Các lỗi nghiêm trọng dưới đây cần được xử lý để hệ thống vận hành ổn định.</h1>
                    </div>
                </div>

                <div class="row">
                    <!-- Lỗi kết nối -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-danger">
                            <div class="panel-heading">
                                Lỗi Kết Nối Hệ Thống
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Mã lỗi</th>
                                            <th>Mô tả</th>
                                            <th>Thời điểm</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>CONN001</td>
                                            <td>Không thể kết nối đến CSDL</td>
                                            <td>12/05/2025 09:32</td>
                                            <td><button class="btn btn-danger">Thử lại</button></td>
                                        </tr>
                                        <tr>
                                            <td>CONN002</td>
                                            <td>Timeout kết nối API thanh toán</td>
                                            <td>12/05/2025 08:15</td>
                                            <td><button class="btn btn-danger">Kiểm tra</button></td>
                                        </tr>
                                        <tr>
                                            <td>CONN003</td>
                                            <td>Lỗi DNS không phân giải được</td>
                                            <td>11/05/2025 22:47</td>
                                            <td><button class="btn btn-danger">Xem chi tiết</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Lỗi phân quyền -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-warning">
                            <div class="panel-heading">
                                Lỗi Phân Quyền Người Dùng
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Mã lỗi</th>
                                            <th>Người dùng</th>
                                            <th>Mô tả</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>AUTH001</td>
                                            <td>user_admin</td>
                                            <td>Không có quyền truy cập trang cài đặt</td>
                                            <td><button class="btn btn-warning">Cấp quyền</button></td>
                                        </tr>
                                        <tr>
                                            <td>AUTH002</td>
                                            <td>lequang_h</td>
                                            <td>Thử truy cập API bị giới hạn</td>
                                            <td><button class="btn btn-warning">Xem nhật ký</button></td>
                                        </tr>
                                        <tr>
                                            <td>AUTH003</td>
                                            <td>nguyen_tu</td>
                                            <td>Tài khoản chưa được phân quyền</td>
                                            <td><button class="btn btn-warning">Phân quyền</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> <!-- /.row -->

                <!-- Gợi ý hành động -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <strong>Gợi ý:</strong> Hãy kiểm tra lại các thiết lập máy chủ, cấu hình kết nối mạng và đảm bảo phân quyền chính xác cho từng tài khoản trong hệ thống.
                        </div>
                    </div>
                </div>
            </div> <!-- /.page-inner -->
        </div> <!-- /.page-wrapper -->
    </div> <!-- /.wrapper -->
    <?php include('footer.php')?>
</body>
</html>
