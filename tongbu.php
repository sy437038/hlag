<?php

    /*这是一个接口调用的方法（post）*/
    $url = 'http://127.0.0.1:9000/?run1=1';
    /*刷新与R3的同步数据*/
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);//要访问的地址
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);//执行结果是否被返回，0是返回，1是不返回
    //curl_setopt($ch, CURLOPT_POST, 1);// 发送一个常规的POST请求
    $output = curl_exec($ch);//执行并获取数据
    echo $output;
    curl_close($ch);

?>