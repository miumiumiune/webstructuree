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
                        <h1 class="page-head-line">Đăng Xuất Tài Khoản</h1>
                        <h3 class="page-subhead-line">Thông tin tài khoản quản trị</h3>
                    </div>
                </div>

                <!-- Thông tin Admin và nút đăng xuất -->
                <div class="row justify-content-center">
                    <div class="col-md-6 col-md-offset-3">
                        <div class="panel panel-default text-center">
                            <div class="panel-heading">
                                Thông tin Quản Trị Viên
                            </div>
                            <div class="panel-body">
                                <img src="/template/Guest/Guest/images/admin/admin.png" alt="Admin Avatar" class="img-circle" width="120" height="120">
                                <h3>Trần Phương Thảo</h3>
                                <p>Email: admin@example.com</p>
                                <p>Quyền hạn: Quản trị hệ thống</p>
                                <br>
                                <form method="post" action="login.php">
                                    <button type="submit" class="btn btn-danger btn-lg">
                                        <i class="fa fa-sign-out"></i> Đăng Xuất
                                    </button>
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
