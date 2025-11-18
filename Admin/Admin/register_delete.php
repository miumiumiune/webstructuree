<?php
include(__DIR__ . '/../../model/model.php');

$getdata = new content();
$delete = $getdata->delete_register($_GET['id']);

if ($delete) {
    echo "<script> 
            alert('Bài viết đã được xóa');
            window.location='../Admin/register_select.php';
          </script>";
} else {
    echo "<script> alert('Bài viết chưa được xóa');</script>";
}
?>
