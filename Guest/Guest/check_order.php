<?php
session_start();
include('../../model/model.php');
$content = new content();
$se_oder = null;  // Khởi tạo biến $se_oder là null

if (!empty($_SESSION['username'])) {
    // Lấy kết quả truy vấn từ phương thức get_order_by_username
    $se_order_result = $content->get_order_by_username($_SESSION['username']); 
    
    // Kiểm tra nếu kết quả trả về là một mysqli_result hợp lệ
    if ($se_order_result) {
        $se_oder = mysqli_fetch_assoc($se_order_result);  // Lấy dữ liệu từ kết quả truy vấn
    } else {
        // Xử lý trường hợp không có kết quả trả về
        echo "Không tìm thấy đơn hàng!";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Ninom - Order</title>

  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="https://fonts.googleapis.com/css?family=Baloo+Chettan|Dosis:400,600,700|Poppins:400,600,700&display=swap" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">
<?php
    include("head.php");
  ?>
    <!-- end header section -->
    <!-- slider section -->
    
    <?php
      include("head-banner.php")
    ?>
  <section class="nav_section">
    <div class="container">
      <div class="custom_nav2">
        <nav class="navbar navbar-expand custom_nav-container">
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="d-flex flex-column flex-lg-row align-items-center">
              <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="fruit.php">Our Furniture</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                <li class="nav-item">
                  <?php 
                  if (!empty($_SESSION['username'])) {
                    echo "<p class='nav-link'>Hello: " . $_SESSION['username'] . 
                    " <a class='nav-link' href='logout.php'>Logout</a></p>";
                  } else {
                    echo "<a class='nav-link' href='login.php'>Login</a>";
                  }
                  ?>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </section>
  <br><br>
   <div class="layout_padding2_top">
    <div class="container">
      <div class="row">
        <div class="offset-lg-2 col-md-10 offset-md-1">
          <form method="POST">
          <div class="table-container">
            <table class="custom-table table-striped">
              <tr>
                <td>Tên hàng</td>
                
                <td><?php echo $se_oder['or_name']?></td>
                </tr>
                <tr>
                <td>số lượng </td>
    
                <td><?php echo $se_oder['or_number']?></td>
                </tr>
                <tr>
                <td>Đơn giá</td>
                <td><?php echo $se_oder['pr_price']?></td>
                </tr>
                <tr>
                <td>Tổng tiền </td>
                <td><?php echo $se_oder['or_total']?></td>
                </tr>
                <tr>
                <td>Trạng thái</td>
                <td><?php if($se_oder['or_status']==0) echo " Đặt hàng thành công";?></td>
                </tr>
                <tr>
                  <td colsapn="2"> Cảm ơn bạn đã mua hàng . Mua tiếp nhấn <a href="fruit.php"> vào đây</td>
                </tr>
                </table>
                </div>
                </form>
                 </div>
      </div>
    </div>
  </div>
</body>

</html>

                
                
                