<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include ('head.php')?>
<body>
    <div id="wrapper">
      <?php include ('head_top.php')?>
        <!-- /. NAV TOP  -->
        <?php include('head_nav.php')?>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Theo dõi tiến trình Admin</h1>
                        <h1 class="page-subhead-line">Dưới đây là các thông tin yêu cầu khách hàng, đơn hàng và các tình trạng lỗi hệ thống cần xử lý.</h1>
                    </div>
                </div>
                <!-- /. ROW  -->

                <!-- Yêu cầu khách hàng -->
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                               Yêu Cầu Khách Hàng
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID Yêu Cầu</th>
                                            <th>Tên Khách Hàng</th>
                                            <th>Loại Yêu Cầu</th>
                                            <th>Tình Trạng</th>
                                            <th>Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#001</td>
                                            <td>Nguyễn Văn A</td>
                                            <td>Thắc mắc sản phẩm</td>
                                            <td>Chưa xử lý</td>
                                            <td><button class="btn btn-info">Xử lý</button></td>
                                        </tr>
                                        <tr>
                                            <td>#002</td>
                                            <td>Trần Thị B</td>
                                            <td>Đổi trả sản phẩm</td>
                                            <td>Đang xử lý</td>
                                            <td><button class="btn btn-info">Xử lý</button></td>
                                        </tr>
                                        <tr>
                                            <td>#003</td>
                                            <td>Phạm Quang C</td>
                                            <td>Câu hỏi bảo hành</td>
                                            <td>Hoàn thành</td>
                                            <td><button class="btn btn-info" disabled>Đã xử lý</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Đơn hàng cần xử lý -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-danger">
                            <div class="panel-heading">
                               Đơn Hàng Cần Xử Lý
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID Đơn Hàng</th>
                                            <th>Tên Khách Hàng</th>
                                            <th>Sản Phẩm</th>
                                            <th>Tình Trạng</th>
                                            <th>Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#101</td>
                                            <td>Lê Minh D</td>
                                            <td>Sản phẩm A</td>
                                            <td>Chờ xác nhận</td>
                                            <td><button class="btn btn-danger">Xác nhận</button></td>
                                        </tr>
                                        <tr>
                                            <td>#102</td>
                                            <td>Nguyễn Quỳnh E</td>
                                            <td>Sản phẩm B</td>
                                            <td>Đang vận chuyển</td>
                                            <td><button class="btn btn-danger" disabled>Đang vận chuyển</button></td>
                                        </tr>
                                        <tr>
                                            <td>#103</td>
                                            <td>Hoàng Anh F</td>
                                            <td>Sản phẩm C</td>
                                            <td>Đã giao</td>
                                            <td><button class="btn btn-danger" disabled>Đã giao</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tình trạng lỗi Web cần duyệt -->
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                               Tình Trạng Lỗi Web
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Mã Lỗi</th>
                                            <th>Mô Tả</th>
                                            <th>Tình Trạng</th>
                                            <th>Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#500</td>
                                            <td>Lỗi máy chủ</td>
                                            <td>Cần xử lý</td>
                                            <td><button class="btn btn-success">Duyệt và xử lý</button></td>
                                        </tr>
                                        <tr>
                                            <td>#404</td>
                                            <td>Không tìm thấy trang</td>
                                            <td>Đã xử lý</td>
                                            <td><button class="btn btn-success" disabled>Đã xử lý</button></td>
                                        </tr>
                                        <tr>
                                            <td>#403</td>
                                            <td>Cấm truy cập</td>
                                            <td>Cần xử lý</td>
                                            <td><button class="btn btn-success">Duyệt và xử lý</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Theo dõi ca làm việc -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                               Theo Dõi Ca Làm Việc
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID Ca</th>
                                            <th>Nhân viên</th>
                                            <th>Thời gian bắt đầu</th>
                                            <th>Thời gian kết thúc</th>
                                            <th>Tình trạng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#001</td>
                                            <td>Nguyễn Văn A</td>
                                            <td>08:00</td>
                                            <td>16:00</td>
                                            <td>Đang làm việc</td>
                                        </tr>
                                        <tr>
                                            <td>#002</td>
                                            <td>Trần Thị B</td>
                                            <td>09:00</td>
                                            <td>17:00</td>
                                            <td>Đang làm việc</td>
                                        </tr>
                                        <tr>
                                            <td>#003</td>
                                            <td>Phạm Quang C</td>
                                            <td>08:30</td>
                                            <td>16:30</td>
                                            <td>Hoàn thành</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. ROW  -->
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER  -->
    <?php include('footer.php')?>
</body>
</html>
