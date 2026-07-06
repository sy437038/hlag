<?php
    //链接数据库
    $servername = "196.100.89.91";
    $username = "info1";
    $password = "709394";
    $database = "invertoryes";
    // 创建连接
    $conn = sqlsrv_connect($servername, array('UID'=>$username, 'PWD'=>$password,'Database'=>$database));
    // 检测连接
    if( $conn == false)
    {
        echo "连接失败！";
        die( print_r( sqlsrv_errors(), true));
    }


    //echo "连接成功";

