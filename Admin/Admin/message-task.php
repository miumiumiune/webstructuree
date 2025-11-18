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
                        <h1 class="page-head-line">Quản Lý Hệ Thống</h1>
                        <h1 class="page-subhead-line">Dưới đây là các mục quản lý nội dung và hệ thống vận hành.</h1>
                    </div>
                </div>

                <div class="row">
                    <!-- Quản lý bài viết và bình luận -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <!-- Quản lý bài viết -->
                        <div class="panel panel-info">
                            <div class="panel-heading">Quản Lý Bài Viết</div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Tiêu đề</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>#P01</td><td>Giới thiệu sản phẩm mới</td><td>Chờ duyệt</td><td><button class="btn btn-info">Duyệt</button></td></tr>
                                        <tr><td>#P02</td><td>Khuyến mãi tháng 5</td><td>Đã đăng</td><td><button class="btn btn-info" disabled>Đã đăng</button></td></tr>
                                        <tr><td>#P03</td><td>Mẹo sử dụng sản phẩm</td><td>Chờ duyệt</td><td><button class="btn btn-info">Duyệt</button></td></tr>
                                        <tr><td>#P04</td><td>So sánh sản phẩm A & B</td><td>Đã đăng</td><td><button class="btn btn-info" disabled>Đã đăng</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Quản lý bình luận -->
                        <div class="panel panel-warning">
                            <div class="panel-heading">Quản Lý Bình Luận</div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Người dùng</th>
                                            <th>Nội dung</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>#C01</td><td>Lê Văn H</td><td>Sản phẩm tốt!</td><td><button class="btn btn-warning">Ẩn</button></td></tr>
                                        <tr><td>#C02</td><td>Nguyễn Thị I</td><td>Chưa nhận được hàng</td><td><button class="btn btn-warning">Phản hồi</button></td></tr>
                                        <tr><td>#C03</td><td>Đoàn Văn J</td><td>Giao hàng chậm</td><td><button class="btn btn-warning">Phản hồi</button></td></tr>
                                        <tr><td>#C04</td><td>Trịnh Hồng K</td><td>Giao diện dễ dùng</td><td><button class="btn btn-warning">Ẩn</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Quản lý email, thanh toán, giao hàng -->
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <!-- Quản lý email -->
                        <div class="panel panel-primary">
                            <div class="panel-heading">Quản Lý Email</div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Email</th>
                                            <th>Chủ đề</th>
                                            <th>Thời gian</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>abc@example.com</td><td>Hỗ trợ đăng nhập</td><td>10/05/2025</td><td><button class="btn btn-primary">Phản hồi</button></td></tr>
                                        <tr><td>lethanh@example.com</td><td>Báo lỗi hệ thống</td><td>09/05/2025</td><td><button class="btn btn-primary">Phản hồi</button></td></tr>
                                        <tr><td>minhanh@example.com</td><td>Thắc mắc thanh toán</td><td>11/05/2025</td><td><button class="btn btn-primary">Phản hồi</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Quản lý thanh toán -->
                        <div class="panel panel-danger">
                            <div class="panel-heading">Quản Lý Thanh Toán</div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Hóa đơn</th>
                                            <th>Khách hàng</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>#INV001</td><td>Trần Văn K</td><td>Chưa thanh toán</td><td><button class="btn btn-danger">Xác nhận</button></td></tr>
                                        <tr><td>#INV002</td><td>Phạm Thị L</td><td>Đã thanh toán</td><td><button class="btn btn-danger" disabled>Đã xác nhận</button></td></tr>
                                        <tr><td>#INV003</td><td>Vũ Văn M</td><td>Đang xử lý</td><td><button class="btn btn-danger">Xác nhận</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Quản lý giao hàng -->
                        <div class="panel panel-success">
                            <div class="panel-heading">Quản Lý Giao Hàng</div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Đơn hàng</th>
                                            <th>Khách hàng</th>
                                            <th>Trạng thái</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>#DH001</td><td>Võ Thị L</td><td>Đang giao</td><td><button class="btn btn-success">Theo dõi</button></td></tr>
                                        <tr><td>#DH002</td><td>Đinh Ngọc N</td><td>Đã giao</td><td><button class="btn btn-success" disabled>Hoàn tất</button></td></tr>
                                        <tr><td>#DH003</td><td>Hồ Thanh O</td><td>Chờ lấy hàng</td><td><button class="btn btn-success">Chuẩn bị</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> <!-- /.row -->
            </div> <!-- /.page-inner -->
        </div> <!-- /.page-wrapper -->
    </div> <!-- /.wrapper -->
    <?php include('footer.php')?>
</body>
</html>
