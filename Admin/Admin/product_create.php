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
        <!-- /. NAV TOP  -->
        <?php include('head_nav.php') ?>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Data Table Product</h1>
                        <h1 class="page-subhead-line">This is dummy text , you can replace it with your original text.
                        </h1>

                    </div>
                </div>
                <!-- /. ROW  -->

                <div class="row">
                    
                        <!--   Create Category -->
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="panel panel-info">
                                    <div class="panel-heading">
                                        Sản Phẩm
                                    </div>
                                    <div class="panel-body">
                                        <form method="post" action="../../controller/controller.php" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label>Tên sản phẩm</label>
                                                <input class="form-control" type="text" name="name">
                                                <p class="help-block"></p>
                                            </div>
                                            <div class="form-group">
                                                <label>Số lượng sản phẩm</label>
                                                <input class="form-control" type="text" name="number">
                                                <p class="help-block"></p>
                                            </div>
                                            <div class="form-group">
                                                <label>Hình ảnh sản phẩm</label>
                                                <input class="form-control" type="file" name="picture">
                                                <p class="help-block"></p>
                                            </div>
                                            <div class="form-group">
                                                <label>Thể loại sản phẩm</label>
                                                <select name="type" id="" class="form-control">
                                                <?php
                                                    include('../../model/model.php');
                                                    $data = new content();
                                                    $item = $data -> select_category(); 
                                                    foreach($item as $i)
                                                    {
                                                        ?>
                                                        <option value="<?php echo $i['ctg_name']?>"><?php echo $i['ctg_name']?></option>
                                                        <?php
                                                    }
                                                    
                                                ?>
                                                </select>
                                                <p class="help-block"></p>
                                            </div>
                                            <div class="form-group">
                                                <label>Ngày nhập sản phẩm</label>
                                                <input class="form-control" type="date" name="date">
                                                <p class="help-block"></p>
                                            </div>
                                            <div class="form-group">
                                                <label>Giá sản phẩm</label>
                                                <input class="form-control" type="text" name="price">
                                                <p class="help-block"></p>
                                            </div>
                                            <div class="form-group">
                                                <label>Mô tả sản phẩm</label>
                                                <input class="form-control" type="text" name="description">
                                                <p class="help-block"></p>
                                            </div>
                                  
                                 
                                            <button type="submit" class="btn btn-info" name="productcreate_submit">Submit </button>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        <!-- End  Create Category -->
                    
                    <!-- /. ROW  -->

                </div>
                <!-- /. PAGE INNER  -->
            </div>
            <!-- /. PAGE WRAPPER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER  -->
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