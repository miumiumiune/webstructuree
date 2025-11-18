<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Danh sách chủng loại</title>

    <!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!--CUSTOM BASIC STYLES-->
    <link href="assets/css/basic.css" rel="stylesheet" />
    <!--CUSTOM MAIN STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
    <!-- GOOGLE FONTS-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>

<body>
    <div id="wrapper">
        <?php include('head_top.php'); ?>
        <?php include('head_nav.php'); ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Danh sách đặt hàng</h1>
                        <h1 class="page-subhead-line">Quản lý thông tin các loại sản phẩm hiện có trong kho.</h1>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Bảng danh sách đơn hàng
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Tên sản phẩm</th>
                                                <th>Tên khách hàng</th>
                                                <th>Số lượng</th>
                                                <th>Đơn giá</th>
                                                <th>Ảnh</th>
                                                <th>Hành động</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            include ('../../model/model.php');
                                            $get_data = new content();
                                            $select_dh = $get_data->select_dh(); 
                                            foreach($select_dh as $i_tk) {
                                            ?>
                                                <tr>
<td><?php echo $i_tk['or_index'] ?></td>
                                                    <td><?php echo $i_tk['pr_name'] ?></td>
                                                    <td><?php echo $i_tk['us_username'] ?></td>
                                                    <td><?php echo $i_tk['or_number'] ?></td>
                                                    <td><?php echo $i_tk['or_total']?> VNĐ</td> 
                                                  
                                                    <td>
                                                        <?php if(!empty($i_tk['picture'])): ?>
                                                            <img src="../UPLOAD/<?php echo $i_tk['pr_picture']; ?>" alt="Image" width="150" height="200">
                                                        <?php else: ?>
                                                            <p>Chưa có ảnh</p>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <a href="#" class="btn btn-success" onclick="xacNhanDonHang(this); return false;">Chấp nhận</a>
                                                        <script>
                                                        function xacNhanDonHang(button) {
                                                        alert("Bạn đã chấp nhận đơn hàng!");

                                                        button.innerText = "Đã xử lý";
                                                        button.classList.remove("btn-success");
                                                        button.classList.add("btn-secondary");
                                                        button.disabled = true;
                                                        }
                                                    </script>

                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- End bảng chủng loại -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="footer-sec">
        &copy; 2024 Lập trình Website PHP | Trần Phương Thảo
    </div>

    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.js"></script>
    <script src="assets/js/jquery.metisMenu.js"></script>
    <script src="assets/js/custom.js"></script>
</body>

</html>