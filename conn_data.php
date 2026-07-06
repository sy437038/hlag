<?php
    //链接数据库
    $servername = "localhost";
    $username = "root";
    $password = "root";
    $database = "mcg_kanban";
    // 创建连接
    $conn = mysqli_connect($servername, $username, $password,$database);
    // 检测连接
    if ($conn->connect_error) {
        die("连接失败: " . $conn->connect_error);
    }
    //echo "连接成功";