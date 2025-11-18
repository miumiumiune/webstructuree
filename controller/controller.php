<?php
session_start();
include('../model/model.php');
$data = new content();
if (isset($_POST['submit_contact']))
 {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $message = $_POST['message'];
    $themmoi = $data->add_new($full_name, $email, $phone_number,  $message);
    if ($themmoi) {
        echo "<script>alert('Liên hệ đã được thêm mới!');
       window.location.href='/template/Guest/Guest/contact.php';
                 </script>";
    } else {
        echo "<script>alert(Liên hệ chưa được thêm mới!');</script>";
    }

 }
?>

<?php
if (isset($_POST['submit_register']))
 {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $cf_password = $_POST['confirm_password'];
    $email = $_POST['email'];

    if ($password != $cf_password) {
        echo "<script>
                alert('Mật khẩu và Nhập lại mật khẩu không khớp');
                window.location='/template/Guest/Guest/register.php';
              </script>";
    }

    
    if (empty($username) || empty($password) || empty($email)) {
        echo "<script>
                alert('Vui lòng nhập đầy đủ thông tin');
                window.location='/template/Guest/Guest/register.php';
              </script>";
    }

    
    $select_user = $data->select_user($username);
    if (mysqli_num_rows($select_user) == 0) {
        
        $insert = $data->register($username,$password,$email);

        if ($insert) {
            echo "<script>
                    alert('Bạn đã đăng ký thành công');
                    window.location='/template/Guest/Guest/login.php';
                  </script>";
        } 
        else {
            echo "<script>
                    alert('Đăng ký thất bại. Vui lòng thử lại.');
                    window.location='/template/Guest/Guest/register.php';
                  </script>";
        }
    } 
    else {
        echo "<script>
                alert('Tên đăng nhập đã tồn tại. Vui lòng chọn tên khác');
                window.location='/template/Guest/Guest/register.php';
              </script>";
    }
}
?> 


<?php

if (isset($_POST['submit_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if (empty($username) || empty($password)) {
        echo "<script>
                alert('Bạn chưa nhập đủ thông tin');
                window.location='/tempale/Guest/Guest/login.php';
              </script>";
    } else {
        $log = $data -> login($username, $password); 
        $num = mysqli_num_rows($log);

        if ($num == 1) {
            $_SESSION['username'] = $username;
            echo "<script>
                    alert('Login thành công');
                    window.location='/template/Guest/Guest/index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Login không thành công')
                    window.location='/template/Guest/Guest/login.php';
                  </script>";
        }
    }
}
if(isset($_POST['txtsub_update']))
{
    $id=$_GET['up'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $updated = $data->update_register($id, $username, $email, $password);

    if ($updated) {
        echo "<script>
                alert('Cập nhật thành công!');
                window.location='/template/Admin/Admin/register_select.php';
              </script>";
    } else {
        echo "<script>
                alert('Cập nhật thất bại. Vui lòng thử lại.');
                window.history.back();
              </script>";
    }
    exit;
}
?>

<?php
    if(isset($_POST['category_submit']))
    {
        $name = $_POST['name'];
        $brand = $_POST['brand'];
    
        $add = $data->add_category($name,$brand);
    
        if ($add) {
            echo "<script>
                    alert('Thêm mới chủng loại thành công!');
                    window.location='/template/Admin/Admin/category_create.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Thêm mới chủng loại thất bại. Vui lòng thử lại.');
                    window.history.back();
                  </script>";
        }
    }
?>

<?php
    if(isset($_POST['productcreate_submit']))
    {
        $name = $_POST['name'];
        $number = $_POST['number'];
        move_uploaded_file($_FILES['picture']['tmp_name'],'../upload/'.$_FILES['picture']['name']);
        $file = $_FILES['picture']['name'];
        $type = $_POST['type'];
        $date = $_POST['date'];
        $price = $_POST['price'];
        $description = $_POST['description'];
    
        $add = $data-> add_product($name, $number, $file, $type, $date, $price, $description);
    
        if ($add) {
            echo "<script>
                    alert('Thêm mới sản phẩm thành công!');
                    window.location='/template/Admin/Admin/product_create.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Thêm mới sản phẩm thất bại. Vui lòng thử lại.');
                    window.history.back();
                  </script>";
        }
    }
?>
<?php
if(isset($_POST['category_update']))
{
    $id=$_GET['up'];
    $name = $_POST['name'];
    $brand = $_POST['brand'];

    $updated = $data->update_category($id, $name, $brand);

    if ($updated) {
        echo "<script>
                alert('Cập nhật thành công!');
                window.location='/template/Admin/Admin/category_select.php';
              </script>";
    } else {
        echo "<script>
                alert('Cập nhật thất bại. Vui lòng thử lại.');
                window.history.back();
              </script>";
    }
    exit;
}
?>
<?php
if(isset($_POST['product_update']))
{
    $id=$_GET['up'];
    $name = $_POST['name'];
    $number = $_POST['number'];
    $file = $_POST['picture'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $updated = $data->update_product($id, $name, $number, $file, $type, $date, $price, $description);

    if ($updated) {
        echo "<script>
                alert('Cập nhật thành công!');
                window.location='/template/Admin/Admin/product_select.php';
              </script>";
    } else {
        echo "<script>
                alert('Cập nhật thất bại. Vui lòng thử lại.');
                window.history.back();
              </script>";
    }
    exit;
}
?>



