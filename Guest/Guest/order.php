<?php
session_start();
include('../../model/model.php');
$get_data = new content();
$select = $get_data->select_product_id($_GET['up']);
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Modern Furniture - Order</title>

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
              <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="fruit.php">Our Fruit</a></li>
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
                <th>Tên sản phẩm</th>
                <th>Hình ảnh sản phẩm</th>
                <th>Đơn giá</th>
                <th colspan="3">Số lượng</th>
              </tr>
              <?php foreach ($select as $se_pro) { ?>
                <tr>
                  <td><?php echo $se_pro['pr_name']; ?></td>
                  <td>
                    <img src="../../upload/<?php echo $se_pro['pr_picture']; ?>" width="50" height="50">
                  </td>
                  <td><?php echo $se_pro['pr_price']; ?></td>
                  <td>
                    <input type="text" name="number" placeholder="1" value="<?php echo $_POST['number'] ?? ''; ?>">
                    <br>Số lượng tối đa: <?php echo $se_pro['pr_number']; ?>
                    </td>
                  <td><input type="submit" name="txtup" value="Update"></td>
                  <td><input type="submit" name="txtdel" value="Delete"></td>
                </tr>

                <?php
                if (isset($_POST['txtdel'])) {
                  header('Location: fruit.php');
                  exit();
                }
                ?>

                <tr>
                  <td colspan="3" align="center">Tổng tiền</td>
                  <td colspan="3">
                    <?php
                    if (isset($_POST['txtup'])) {
                      $qty = $_POST['number'];
                      if ($qty <= 0) {
                        echo "<script>alert('Bạn không được nhập số âm')</script>";
                      } elseif ($qty > $se_pro['pr_number']) {
                        echo "Bạn chọn quá số lượng cho phép";
                      } else {
                        $total = $se_pro['pr_price'] * $qty;
                        echo $total . " VND";
                      }
                    }
                    ?>
                  </td>
                </tr>

                <tr>
                  <td colspan="3"></td>
                  <td><input type="submit" name="txtsub" value="Xác nhận"></td>
                </tr> 

                <?php
                if (isset($_POST['txtsub'])) {
                  if ($se_pro['pr_number'] == 0) {
                    echo "<script>alert('Sản phẩm bạn chọn đã hết. Vui lòng chọn sản phẩm khác')</script>";
                  } elseif (empty($_POST['number'])) {
                    echo "<script>alert('Bạn chưa nhập số lượng')</script>";
                  } else {
                    if (empty($_SESSION['username'])) {
                      echo "<script>
                        if(confirm('Bạn phải đăng nhập để đặt hàng')) {
                          window.location='login.php';
                        }
                      </script>";
                    } elseif ($_POST['number'] > $se_pro['pr_number']) {
                      echo "<script>alert('Số lượng không đủ, vui lòng chọn lại')</script>";
                    } else {
                      $_SESSION['product'] = $se_pro['pr_index'];
                      $number_total = $se_pro['pr_number'] - $_POST['number'];
                      $update = $get_data->update_number($number_total, $se_pro['pr_index']);
                      $insert = $get_data->insert_order(
                        $se_pro['pr_index'],
                        $_SESSION['username'],
                        $_POST['number'],
                        $se_pro['pr_price'] * $_POST['number'],
                        0
                      );
                      if ($insert) {
                        header('Location: check_order.php');
                        exit();
                      } else {
                        echo "Không thành công";
                      }
                    }
                  }
                }
                ?>
              <?php } ?>
            </table>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
