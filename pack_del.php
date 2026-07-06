<?php
    require 'conn_data.php';
    $id = $_GET['id'];
    $sql_del = "delete from print_shourong where ID='$id'";
    $result_del = mysqli_query($conn,$sql_del);
    echo "<script>  alert('数据已删除！');location.href='".$_SERVER["HTTP_REFERER"]."';</script>";

?>