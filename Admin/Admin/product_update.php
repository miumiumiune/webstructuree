<?php
include ('../../model/model.php');

$get_data = new content(); // Khởi tạo đối tượng

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select_product = $get_data->select_product_id($id);
    foreach ($select_product as $i_pr);
} else {
    echo "Không có ID được truyền qua URL.";
    exit;
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Responsive Bootstrap Advance Admin Template</title>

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
        <?php include('head_top.php') ?>
        <?php include('head_nav.php') ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Cập Nhật Thông Tin Product</h1>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Cập nhật thông tin sản phẩm
                            </div>
                            <div class="panel-body">
                                <form method="post" action="/template/controller/controller.php?up=<?php echo $_GET['id']?>">

                                    <div class="form-group">
                                        <label for="name">Tên sản phẩm:</label>
                                        <input type="text" name="name" class="form-control" id="name" value="<?php echo $i_pr['pr_name']?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="number">Số lượng sản phẩm:</label>
                                        <input type="number" name="number" class="form-control" id="number" value="<?php echo $i_pr['pr_number']?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="picture">Hình ảnh sản phẩm:</label>
                                        <input type="file" name="picture" class="form-control" id="picture" value="<?php echo $i_pr['pr_picture']?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="type">Thể loại sản phẩm:</label>
                                        <input type="type" name="type" class="form-control" id="type" value="<?php echo $i_pr['pr_type']?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="date">Ngày nhập sản phẩm:</label>
                                        <input type="date" name="date" class="form-control" id="date" value="<?php echo $i_pr['pr_date']?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="price">Giá sản phẩm:</label>
                                        <input type="price" name="price" class="form-control" id="price" value="<?php echo $i_pr['pr_price']?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="description">Mô tả sản phẩm:</label>
                                        <input type="description" name="description" class="form-control" id="description" value="<?php echo $i_pr['pr_description']?>">
                                    </div>
                                    

                                    <button type="submit" name="product_update" class="btn btn-primary">Cập nhật</button>
                                    <a href="../Admin/product_select.php" class="btn btn-link">Hiển thị danh sách</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="footer-sec">
        &copy; 2024 Lập trình Website PHP | Teacher Van
    </div>
    <!-- /. FOOTER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS -->
    <script src="assets/js/bootstrap.js"></script>
    <!-- METISMENU SCRIPTS -->
    <script src="assets/js/jquery.metisMenu.js"></script>
    <!-- CUSTOM SCRIPTS -->
    <script src="assets/js/custom.js"></script>
</body>

</html>