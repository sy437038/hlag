<?php
    require 'conn_data.php';
    $id =$_POST['id'];
    $client = $_POST['cl'];
    $MCG_wuliao_number = $_POST['MCG_no'];
    $client_no = $_POST['cl_no'];
    $cangku_name = $_POST['cangk'];
    $shourong = $_POST['shr'];
    $tuorong = $_POST['packs'];
    $simple_number = $_POST['simple_no'];

    $sql_compare = "select * from print_shourong where ID='$id'";
    $result_compare = mysqli_query($conn,$sql_compare);
    $row = mysqli_fetch_array($result_compare);
    if($row['MCG_wuliao_number']==$MCG_wuliao_number && $row['cangku_name']==$cangku_name && $row['client']==$client && $row['client_wuliao_number']==$client_no && $row['shourong']==$shourong && $row['tuorong']==$tuorong && $row['simple_number']==$simple_number){
        echo "<script>  alert('数据没有改动，请修改后再更新');history.back();</script>";
    }else{
        $sql_updata = "update print_shourong set 
                        MCG_wuliao_number='$MCG_wuliao_number',
                        cangku_name='$cangku_name',
                        shourong='$shourong',
                        tuorong='$tuorong',
                        client_wuliao_number='$client_no',
                        client='$client',
                        simple_number='$simple_number',
                        method='更改'              
                        where ID='$id'";
        $result_updata = mysqli_query($conn,$sql_updata);
        echo "<script>  alert('更新成功！');window.location.href='pack_edit.php';</script>";
    }


