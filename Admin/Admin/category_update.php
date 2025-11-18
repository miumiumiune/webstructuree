<?php
include ('../../model/model.php');

$get_data = new content(); // Khởi tạo đối tượng

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select_category = $get_data->select_category_id($id);
    foreach ($select_category as $i_ctg);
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
                        <h1 class="page-head-line">Cập Nhật Thông Tin Category</h1>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Cập nhật thông tin chủng loại
                            </div>
                            <div class="panel-body">
                                <form method="post" action="/template/controller/controller.php?up=<?php echo $_GET['id']?>">

                                    <div class="form-group">
                                        <label for="name">Tên chủng loại:</label>
                                        <input type="text" name="name" class="form-control" id="name" value="<?php echo $i_ctg['ctg_name']?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="brand">Nhãn hàng:</label>
                                        <input type="brand" name="brand" class="form-control" id="brand" value="<?php echo $i_ctg['ctg_brand']?>">
                                    </div>

                                    <button type="submit" name="category_update" class="btn btn-primary">Cập nhật</button>
                                    <a href="../Admin/category_select.php" class="btn btn-link">Hiển thị danh sách</a>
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