<?php


//利用PHPExcel实现Excel文件的读取demo示例：




//利用php读取excel数据
header("Content-type:text/html;charset=utf-8");               //设置页面内容是html，编码格式是utf-8
require "Classes/PHPExcel.php";
/*
$filename = $_FILES['file']['tmp_name'];
$objPHPExcelReader = PHPExcel_IOFactory::load($filename);      //加载excel文件
foreach($objPHPExcelReader->getWorksheetIterator() as $sheet)  //循环读取sheet
{
    foreach($sheet->getRowIterator() as $row)                  //逐行处理
    {
        if($row->getRowIndex()<1)                              //确定从哪一行开始读取
        {
            continue;
        }
        foreach($row->getCellIterator() as $cell)              //逐列读取
        {
            $data = $cell->getValue();                         //获取cell中数据
            echo $data;
        }
        echo '<br/>';
    }
}
*/

    $file=$_FILES['file']['tmp_name'];
    getCsv($file);

    function getCsv($file){
        $filename = "xls/".$file.".xls";

        $objReader = new PHPExcel_Reader_Excel5();

        //$objReader = PHPExcel_IOFactory::createReader('Excel5');

        $objPHPExcel = $objReader->load($filename);

        //$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');

        $objWriter = new PHPExcel_Writer_CSV($objPHPExcel);

        $objWriter->save(str_replace('.xls', '.csv',$filename));

        $root = "xls/".$file.".csv";

        $newRoot='csv/'.$file.'.csv'; //新目录

        copy($root,$newRoot); //拷贝到新目录

        unlink($root); //删除旧目录下的文件

    }
/*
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

        if ($len_result==0)
        {
            echo "<script>  alert('必填数据不能为空，请检查后再操作！');history.back();</script>";
            exit;
        }elseif($len_result==12 && is_array($result[0])==false){
            echo "存在数据有相同，请确认后再新加数据($result[0],$result[1],$result[2],$result[3],$result[4],$result[5])";
            //echo "<script>  alert('存在数据有相同，请确认后再新加数据');history.back();</script>";
            exit;
        }

        for($i = 1; $i < $len_result; $i++) //循环获取各字段值
        {
            $PLANT = $result[$i][0];
            $MATERIAL_CODE = $result[$i][1]; //中文转码
            $SAFEKEEPING = $result[$i][2];
            $MRP_NAME = $result[$i][3];
            $MRP_TYPE = $result[$i][4];
            $MAT_TYPE = $result[$i][5];//iconv('gb2312', 'utf-8',$result[$i][5]);
            $MAT_GROUP = $result[$i][6];
            $JIGYO = $result[$i][7];
            $BUMON = $result[$i][8];
            $UNIT = $result[$i][9];
            $AMOUNT = $result[$i][10];
            $MATERIAL_NAME = $result[$i][11];

            $data_values = "('$PLANT','$MATERIAL_CODE','$SAFEKEEPING','$MRP_NAME','$MRP_TYPE','$MAT_TYPE','$MAT_GROUP','$JIGYO','$BUMON','$UNIT','$AMOUNT','$MATERIAL_NAME')";
            $data_values = iconv('utf-8', 'gb2312', $data_values);

            $query = sqlsrv_query($conn, "insert into pack_qty (kh,parts_no,kx_parts_no,packs,nums,cangku_name,zl) values $data_values SELECT @@IDENTITY AS ID"); //批量插入数据表中

            if($query!=0)
            {
                echo "<script>  alert('导入成功！');window.location.href='pack_edit.php';</script>";
            }else{
                echo "已导入部分数据，发现".$i."条数据有错";
                //echo "导入第" . $i . "条数据失败:  " . $query . "<br>" . sqlsrv_errors($conn);
                break;
            }
        }
        fclose($handle); //关闭指针

    }elseif ($action=='export') //导出CSV，暂未开通使用
    {

    }




    function input_csv($handle)//导入CSV
    {

        $out = array ();
        $n = 0;
        while ($data = fgetcsv($handle, 10000))
        {
            $num = count($data);
            for ($i = 0; $i < $num; $i++)
            {
                $out[$n][$i] = $data[$i];

            }

            $PLANT = $out[$i][0];
            $MATERIAL_CODE = $out[$i][1]; //中文转码
            $SAFEKEEPING = $out[$i][2];
            $MRP_NAME = $out[$i][3];
            $MRP_TYPE = $out[$i][4];
            $MAT_TYPE = $out[$i][5];//iconv('gb2312', 'utf-8',$result[$i][5]);
            $MAT_GROUP = $out[$i][6];
            $JIGYO = $out[$i][7];
            $BUMON = $out[$i][8];
            $UNIT = $out[$i][9];
            $AMOUNT = $out[$i][10];
            $MATERIAL_NAME = $out[$i][11];

            $values = "('$PLANT','$MATERIAL_CODE','$SAFEKEEPING','$MRP_NAME','$MRP_TYPE','$MAT_TYPE','$MAT_GROUP','$JIGYO','$BUMON','$UNIT','$AMOUNT','$MATERIAL_NAME')";
            $values = iconv('utf-8', 'gb2312', $values);
            if($PLANT==""||$MATERIAL_CODE==""|| $SAFEKEEPING==""|| $AMOUNT==""){
                //echo "<script>  alert('已导入部分数据，发现第'.$n.'条数据为空，请检查后再操作！');history.back();</script>";
                return $out=[];
                exit;
            }else {
                $servername = "196.100.89.91";
                $username = "info1";
                $password = "709394";
                $database = "StockArea";
                $conn =sqlsrv_connect($servername, array('UID'=>$username, 'PWD'=>$password,'Database'=>$database));
                $sql = "select * from pack_qty ";
                $result = sqlsrv_query($conn, $sql);
                while ($row = sqlsrv_fetch_array($result)) {
                    if ($row['parts_no'] == $parts_no && $row['kh'] == $kh && $row['kx_parts_no'] == $kx_parts_no ) {

                        //echo "<script>  alert('已存在与第'.$n.'条数据有相同，请确认后再新加数据');history.back();</script>";
                        return $out[$n];
                        exit;
                    }
                }
            }
            $n++;
        }
        return $out;
    }
*/
?>