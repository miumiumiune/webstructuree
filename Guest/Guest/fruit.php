<!DOCTYPE html>
<html>

<head>
<?php
    include("indexhead.php");
  ?>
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
    <!-- end header section -->
  </div>

  <!-- nav section -->

  <?php
    include("nav.php");
  ?>

  <!-- end nav section -->

  <!-- fruit section -->

  <section class="fruit_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <hr>
        <h2>
          Attract Furniture
        </h2>
      </div>
    </div>
    <div class="container-fluid">
      <div class="fruit_container">
      <?php
    include('../../model/model.php');
    $getdata=new content();
    $select = $getdata->select_product();
    $num_of_page=6; //Mỗi trang có 6 bản ghi
    $total=mysqli_num_rows($select); //Tổng số bản ghi
    $total_page=ceil($total/$num_of_page); //Tổng số trang
    if(isset($_GET['page'])) $page=$_GET['page'];
    else $page=1; //Trang hiện tại */
    $start_page=(($page-1) * $num_of_page);
    $select_product_limit= $getdata -> select_product_limit($start_page,$num_of_page);
    foreach($select_product_limit as $se_pro)
    {
      ?>
        <div class="box">
          <img src="../../upload/<?php echo $se_pro['pr_picture']?>" 
          style="height:100%" alt="">
          <div class="link_box">
            <h5>
              <?php echo $se_pro['pr_name']?>
            </h5>
            <a href="order.php?up=<?php echo $se_pro['pr_index']?>">
              Buy Now
            </a>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
    <?php
    
    if($page >1 && $total_page>1)
    {
      echo '<a href="fruit.php?page='.($page-1).'">Prev</a>';
    }
       for($i=1; $i<$total_page; $i++)
       {
        if($i==$page)
            echo "<span> ".$i."</span> ";
        else 
          {
            echo '<a href="fruit.php?page='.$i.'">'.$i.'</a>';
          }
       }
    if($page <$total_page && $total_page>1)
    {
      echo '<a href="fruit.php?page='.($page+1).'">Next</a>' ;
    }
    ?>

  </section>

  <!-- end fruit section -->


  <!-- info section -->

  <section class="info_section layout_padding">
    <div class="container">
      <div class="info_logo">
        <h2>
          Modern Furniture
        </h2>
      </div>
      <div class="info_contact">
        <div class="row">
          <div class="col-md-4">
            <a href="">
              <img src="images/location.png" alt="">
              <span>
              110 Hoàn Kiếm, Ba Đình, Hà Nội
              </span>
            </a>
          </div>
          <div class="col-md-4">
            <a href="">
              <img src="images/call.png" alt="">
              <span>
                Call : +012334567890
              </span>
            </a>
          </div>
          <div class="col-md-4">
            <a href="">
              <img src="images/mail.png" alt="">
              <span>
                Furniture@gmail.com
              </span>
            </a>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-8 col-lg-9">
          <div class="info_form">
            <form action="">
              <input type="text" placeholder="Enter your email">
              <button>
                subscribe
              </button>
            </form>
          </div>
        </div>
        <div class="col-md-4 col-lg-3">
          <div class="info_social">
            <div>
              <a href="">
                <img src="images/facebook-logo-button.png" alt="">
              </a>
            </div>
            <div>
              <a href="">
                <img src="images/twitter-logo-button.png" alt="">
              </a>
            </div>
            <div>
              <a href="">
                <img src="images/linkedin.png" alt="">
              </a>
            </div>
            <div>
              <a href="">
                <img src="images/instagram.png" alt="">
              </a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- end info section -->


  <!-- footer section -->
  <?php
    include("footer.php");
  ?>
  <!-- footer section -->


  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <?php
    include("script.php");
  ?>

</body>

</html>