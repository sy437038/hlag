<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="Content-Language" content="zh-cn">
    <title>更改品番</title>
    <script type="text/javascript">
        <!--
        function txtFocus() {
            var e = window.event;
            var obj = e.srcElement;   //当前对象
            obj.style.background = "#ffff66";
        }

        function txtBlur() {
            var e = window.event;
            var obj = e.srcElement;
            obj.style.background = "#ffffff";
        }
        -->
    </script>
    <script>
        function is_update(){
            if(confirm("确定要更新该记录吗？")){
                return true;
            }else{
                return false;
            }
        }
    </script>

</head>
<body topmargin="10">
<!--最外框开始-->
<div style="margin-left:auto;margin-right:auto;width:1024px; ">

    <table border="1" width="100%" align=center>
        <tr>
            <td colspan=6 align=center bgcolor=#000000>
                <font color="#FFFFFF">
                    <font face="黑体" size=6 style="font-weight:bold;" >更新设置</font>
                </font>
            </td>
        </tr>
    </table>
    <form name="up1" method="POST" action="pack_update.php">
    <table width="100%" cellspacing="5" cellpadding="2" align="center">
        <?php
        require 'conn_data.php';
        $sh_id = $_GET['id'];
        if(isset($sh_id)){
            $sql_change = "select * from print_shourong where ID='$sh_id' ";
            $result_change = mysqli_query($conn, $sql_change);
            while ($row = mysqli_fetch_array($result_change)){
                echo "<tr>
                        <td><font size='4' face='宋体'><b>客户代码:</b></font></td>
                            <td><input type='text' name='cl' size='20' style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['client']."></td>
                        <td><font size='4' face='宋体'><b>MCG品番:</b></font></td>
                            <td><input type='text' name='MCG_no' size='20' style='width: 200px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['MCG_wuliao_number']."></td>
                        <td ><font size='4' face='宋体'><b>客户品番:</b></font></td>
                        <td><input type='text' name='cl_no' size='20' style='width: 200px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['client_wuliao_number']."></td>
                      </tr>
                      <tr>
                        <td><font size='4' face='宋体'><b>仓库名称:</b></font></td>
                            <td><input type='text' name='cangk' size='20' style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['cangku_name']."></td>
                        <td><font size='4' face='宋体'><b>创建时间:</b></font></td>
                            <td style='color: #c60f0f'><b style='color: #0d0101'>".$row['timestamp']."</b>(自动获取)</td>
                        <td><font size='4' face='宋体'><b>ID号:</b></font></td>
                            <td style='color: #c60f0f'><input type='text' name='id' size='20' style='width: 80px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['ID'].">(无需更改)</td>
                      </tr>
                      <tr>
                        <td><font size='4' face='宋体'><b>包装数:</b></font></td>
                            <td><input type='text' name='shr' size='20' style='width: 80px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['shourong']."></td>
                        <td><font size='4' face='宋体'><b>托容数:</b></font></td>
                            <td><input type='text' name='packs' size='20' style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['tuorong']."></td>
                        <td><font size='4' face='宋体'><b>简号:</b></font></td>
                            <td><input type='text' name='simple_no' size='20' style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=".$row['simple_number']."></td>
                        <td><input type='submit' name='Submit' value='更新' onclick='return is_update();' style='width:80px;height:26px;background-color:#FFCCCC;font-family: 宋体; font-size: 13pt;' onmouseover=\"this.style.backgroundColor='#00CC66';\" onmouseout=\"this.style.backgroundColor='#FFCCCC';\"></td>
                      </tr>";
            }
        }

        ?>
    </table>

    </form>



</div>
<!--最外框结束-->
</body>
</html>

