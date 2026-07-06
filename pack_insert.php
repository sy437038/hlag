<?php
        require 'conn_data.php';

        $client = $_POST['cl'];
        $MCG_wuliao_number = $_POST['MCG_no'];
        $client_no = $_POST['cl_no'];
        $cangku_name = $_POST['cangk'];
        $shourong = $_POST['shr'];
        $tuorong = $_POST['packs'];
        $simple_number = $_POST['simple_no'];
        $count = 0; //用于统计是否出现相同的数据
        if($client==""||$MCG_wuliao_number==""|| $client_no==""|| $cangku_name==""|| $shourong==""||$tuorong==""){
            echo "<script>  alert('必填数据不能有空！');history.back();</script>";
        }else{
            $sql = "select * from print_shourong ";
            $result = mysqli_query($conn,$sql);
            while ($row = mysqli_fetch_array($result)){
                if($row['MCG_wuliao_number']==$MCG_wuliao_number &&$row['client']==$client &&$row['client_wuliao_number']==$client_no &&$row['shourong']==$shourong &&$row['tuorong']==$tuorong){
                    $count++;
                    echo "<script>  alert('已存在有相同的数据，请确认后再新加数据');history.back();</script>";
                    break;
                }
            }
            if($count==0){
                $sql_insertdata = "insert into print_shourong (ID, MCG_wuliao_number, cangku_name, shourong, tuorong, client_wuliao_number, client, simple_number, timestamp, method)VALUES 
                                            (NULL,'$MCG_wuliao_number','$cangku_name','$shourong','$tuorong','$client_no','$client','$simple_number',NULL,'新增')";
                $result_insertdata = mysqli_query($conn,$sql_insertdata);

            }

            if($result_insertdata!=0){
                echo "<script>  alert('新增成功！');window.location.href='pack_edit.php';</script>";
            }else{
                echo "插入数据失败:  ".$sql_insertdata."<br>". mysqli_error($conn);
            }
        }


