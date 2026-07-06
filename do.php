<?php



require "conn_data.php";

$action = $_GET['action'];
if ($action == 'import') { //导入CSV
    $filename = $_FILES['file']['tmp_name'];
    if(empty ($filename))
    {
        echo '请选择要导入的CSV文件！';
        exit;
    }
        $handle = fopen($filename, 'r');
        $result = input_csv($handle); //解析csv
        $len_result = count($result);

    if($len_result==0)
    {
        echo '没有任何数据！';
        exit;
    }

    for($i = 1; $i < $len_result; $i++) //循环获取各字段值
    {
        $parts_no = iconv('gb2312', 'utf-8', $result[$i][1]); //中文转码
        $vonder = iconv('gb2312', 'utf-8', $result[$i][2]);
        $order_n = $result[$i][3];
        $s_date = $result[$i][4];
        $p_date = $result[$i][5];
        $amount = $result[$i][6];
        $data_values .= "(null,'$parts_no','$vonder','$order_n','$s_date','$p_date','$amount'),";

    }
    $data_values = substr($data_values,0,-1); //去掉最后一个逗号
    echo $data_values;
    fclose($handle); //关闭指针
    /*
    $query = mysqli_query($conn,"insert into bapiget_pdate (id,parts_no,vonder,order_slip_number,sdate,pdate,amount) values $data_values"); //批量插入数据表中
    echo $query;
    if($query)
    {
        echo '导入成功！';
    }else{
        echo '导入失败！';


    }*/




}elseif($action=='export') //导出CSV
{
    //导出处理
}


function input_csv($handle)
{
    $out = array ();
    $n = 0; //定义第几行
    while ($data = fgetcsv($handle, 10000)) //获取当前行的内容，并返回一个数组
    {
        $num = count($data); //计算一行的数组元素个数
        for ($i = 0; $i < $num; $i++)
        {
            $out[$n][$i] = $data[$i];

        }
        $n++;
    }
    return $out;
}

?>
