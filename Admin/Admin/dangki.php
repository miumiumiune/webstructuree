<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include('head.php') ?>
<body>
    <div id="wrapper">
        <?php include('head_top.php') ?>
        <?php include('head_nav.php') ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <!-- Tiêu đề -->
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="page-head-line">Đăng Ký Tài Khoản</h1>
                        <h3 class="page-subhead-line">Vui lòng điền đầy đủ thông tin để tạo tài khoản mới.</h3>
                    </div>
                </div>

                <!-- Form đăng ký -->
                <div class="row justify-content-center">
                    <div class="col-md-6 col-md-offset-3">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <strong>Form Đăng Ký</strong>
                            </div>
                            <div class="panel-body">
                                <!-- Kiểm tra thông báo thành công -->
                                <?php if (isset($_GET['success']) && $_GET['success'] == 'true') { ?>
                                    <div class="alert alert-success text-center">
                                        <strong>Đăng ký thành công!</strong> Bạn có thể <a href="login.php">đăng nhập</a> ngay bây giờ.
                                    </div>
                                <?php } ?>

                                <form action="register_process.php" method="POST">
                                    <div class="form-group">
                                        <label>Họ và Tên</label>
                                        <input type="text" name="fullname" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label>Tên Đăng Nhập</label>
                                        <input type="text" name="username" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label>Mật Khẩu</label>
                                        <input type="password" name="password" class="form-control" required />
                                    </div>
                                    <div class="form-group">
                                        <label>Xác Nhận Mật Khẩu</label>
                                        <input type="password" name="confirm_password" class="form-control" required />
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fa fa-user-plus"></i> Đăng Ký
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- /.page-inner -->
        </div> <!-- /.page-wrapper -->
    </div> <!-- /.wrapper -->
    <?php include('footer.php') ?>
</body>
</html>
