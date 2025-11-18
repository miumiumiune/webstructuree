<?php
include('connect.php');

class content
{
    public function add_new($fullname, $email, $phone, $message)
    {
        global $conn;
        $sql = "INSERT INTO contact(ct_fullname, ct_email, ct_phone, ct_message)
                VALUES ('$fullname','$email','$phone','$message')";
        
        return mysqli_query($conn, $sql);
    }

    public function select_new()
    {
        global $conn;
        $sql = "SELECT * FROM contact";
        return mysqli_query($conn, $sql);
    }

    public function select_news_id($up)
    {
        global $conn;
        $sql = "SELECT * FROM contact WHERE ct_index = '$up'";
        return mysqli_query($conn, $sql);
    }

    public function update_news($full_name, $email, $phone_number, $message, $id)
    {
        global $conn;
        $sql = "UPDATE contact 
                SET full_name   = '$full_name',
                    email       = '$email',
                    phone_number= '$phone_number',
                    message     = '$message'
                WHERE ct_index        = '$id'";
        return mysqli_query($conn, $sql);
    }

    public function delete_news($del)
    {
        global $conn;
        $sql = "DELETE FROM contact WHERE ct_index = '$del'";
        return mysqli_query($conn, $sql);
    }

    // User registration & login methods

    public function select_user($username)
    {
        global $conn;
        $sql = "SELECT * FROM users WHERE us_username = '$username'";
        return mysqli_query($conn, $sql);
    }

    public function register($username,$password,$email)
    {
        global $conn;
        $sql = "INSERT INTO users (us_username,us_password,us_email)
                VALUES ('$username','$password','$email')";
        return mysqli_query($conn, $sql);
    }

    public function login($username, $password)
    {
        global $conn;
        $sql = "SELECT * FROM users 
                WHERE us_username = '$username' 
                  AND us_password = '$password'";
         
        return mysqli_query($conn, $sql);
    }

    // Additional user management

    public function select_register()
    {
        global $conn;
        $sql = "SELECT * FROM users";
        return mysqli_query($conn, $sql);
    }

    public function select_register_id($up)
    {
        global $conn;
        $sql = "SELECT * FROM users WHERE us_index = '$up'";
        return mysqli_query($conn, $sql);
    }

    public function update_register($id, $username, $email, $password )
    {
        global $conn;
        $sql = "UPDATE users
                SET us_username = '$username',
                    us_email    = '$email',
                    us_password = '$password'
                WHERE us_index = '$id'";
        return mysqli_query($conn, $sql);
    }

    public function delete_register($del)
    {
        global $conn;
        $sql = "DELETE FROM users WHERE us_index = '$del'";
        return mysqli_query($conn, $sql);
    }

    public function add_category($name,$brand)
    {
        global $conn;
        $sql = "INSERT INTO category(ctg_name, ctg_brand) VALUES ('$name','$brand')";
        return mysqli_query($conn, $sql);
    }

    public function select_category()
    {
        global $conn;
        $sql = "SELECT * FROM category";
        return mysqli_query($conn, $sql);
    }
    public function select_category_id($id)
    {
        global $conn;
        $sql = "SELECT * FROM category WHERE ctg_index='$id'";
        return mysqli_query($conn, $sql);
    }
    public function update_category($id, $name, $brand) 
    {
        global $conn;
        $sql = "UPDATE category SET ctg_name = '$name', ctg_brand = '$brand' WHERE ctg_index = '$id'"; 
        return mysqli_query($conn, $sql);
    }
    public function delete_category($del)
    {
        global $conn;
        $sql = "DELETE FROM category WHERE ctg_index = '$del'";
        return mysqli_query($conn, $sql);
    }
    public function add_product($name, $number, $file, $type, $date, $price, $description)
    {
        global $conn;
        $sql = "INSERT INTO product(pr_name, pr_number, pr_picture, pr_type, pr_date, pr_price, pr_description) VALUES ('$name', '$number', '$file', '$type', '$date', '$price', '$description')";
        return mysqli_query($conn, $sql);
    }

    public function select_product()
    {
        global $conn;
        $sql = "SELECT * FROM product";
        return mysqli_query($conn, $sql);
    }

    public function select_product_id($id)
    {
        global $conn;
        $sql = "SELECT * FROM product WHERE pr_index='$id'";
        return mysqli_query($conn, $sql);
    }
    

    public function select_product_limit($start_page,$num_of_page)
    {
        global $conn;
        $sql = "SELECT * FROM product LIMIT $start_page, $num_of_page";
        return mysqli_query($conn, $sql);
    }

    public function update_product($id, $name, $number, $file, $type, $date, $price, $description)
    {
        global $conn;
        $sql = "UPDATE product SET pr_name = '$name', pr_number = '$number', pr_picture = '$file', pr_type = '$type', pr_date = '$date', pr_price = '$price', pr_description = '$description' WHERE pr_index = '$id'";
        return mysqli_query($conn, $sql);
    }
    public function delete_product($del)
    {
        global $conn;
        $sql = "DELETE FROM product WHERE pr_index = '$del'";
        return mysqli_query($conn, $sql);
    } 
    function select_order($name,$id)
    {
        global $conn;
        $sql="SELECT * FROM(product inner join order_pr on product.pr_index=order_pr.or_index)
        inner join users on order_pr.or_name=users.us_username
        where order_pr.or_name='$name'and order_pr.or_index=$id";
        $run=mysqli_query($conn,$sql);
        return$run;
    }
    function update_number($number,$id)
    {
        global $conn;
        $sql="UPDATE product SET pr_number = $number WHERE pr_index = '$id'";

        
        $run=mysqli_query($conn,$sql);
        return$run;
    }
    public function insert_order( $id, $name, $number, $total, $status) {
         global $conn;
        $sql = "INSERT INTO order_pr ( pr_index,or_name, or_number, or_total, or_status)
                VALUES ('$id','$name', '$number', '$total', '$status')";
        return mysqli_query($conn, $sql);
    }
    public function get_order_by_username($username) {
        global $conn;
        $sql = "
        SELECT 
            product.pr_name, 
            order_pr.or_name, 
            order_pr.or_number, 
            product.pr_price, 
            order_pr.or_total, 
            order_pr.or_status
        FROM order_pr
        JOIN product ON order_pr.pr_index = product.pr_index  
        WHERE order_pr.or_name = '$username'  
        ORDER BY order_pr.or_index DESC
        LIMIT 1";
        $run = mysqli_query($conn, $sql);
        return $run;
    }
    function select_dh()
    {
        global $conn;
        $sql="SELECT * FROM(product inner join order_pr on product.pr_index=order_pr.or_index)
        inner join users on order_pr.or_name=users.us_username";
        $run=mysqli_query($conn,$sql);
        return$run;
    }
    
}

?>
