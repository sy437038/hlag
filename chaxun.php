<html >
<head>
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
    <title>唛头打印界面</title>
</head>
<script src="js/check-all.js"></script>

<body topmargin='0' leftmargin='0'>

    <form name="f2" method="post" action="print_list_action1.php" target="_blank" onsubmit="return is_check();">
        <table cellpadding="0" cellspacing="1" bgcolor="#dddddd" align="center" width="100%" border="1">
                             <tr>
                                 <td colspan=12 align=right width="100%" ><span style=" ">
                                    <span style="font-size:12px ">全选<input name="chkAll" type='checkbox' id="chkAll" onClick="CheckAll(f2)" value="checkbox" />
                                    <input type=submit name=p value="打票"></span>
                                 </td>
                             </tr>
        </table>
        <div style="height: 560px;overflow: auto">
        <table cellpadding="0" cellspacing="1" bgcolor="#dddddd" align="center" width="100%" border="1">
             <tr width="100%">
                 <th width="10%" align="center"><font size="2" >客户</font></th>
                 <th width='16%' align='center'><font size='2'>客户物料号码</font></th>
                 <th width='25%' align='center'><font size='2'>MCG物料名称</font></th>
                 <th width='7%' align='center'><font size='2'>订单数量</font></th>
                 <th width='13%' align='center'><font size='2'>到货日期</font></th>
                 <th width='9%' align='center'><font size='2'>到货地点</font></th>
                 <th width='17%' align='center'><font size='2'>MCG物料号码</font></th>
                 <th width='3%' align='center'><font size='2'>结束</font></th>
             </tr>
                <?php
                    require 'conn_data.php';
                    $startdate = $_POST['startday'];
                    $enddate = $_POST['endday'];
                    $cang = trim($_POST['cang']);
                    $mcgwl = trim($_POST['mcgwl']);
                    $khwl = trim($_POST['khwl']);
                    $kh = trim($_POST['khpo']);
                    if($cang ==''){
                        $sql_date = "select id1,arrive_date,print_card.MCG_wuliao_number,client,client_wuliao_number,MCG_wuliao_name,order_quantity,cangku_name
                                    from print_card LEFT JOIN print_shourong ON (print_card.MCG_wuliao_number=print_shourong.MCG_wuliao_number) AND (print_card.cangku=print_shourong.client)
                                    where (arrive_date between '$startdate' and  '$enddate') AND (print_card.MCG_wuliao_number like '%$mcgwl%')AND(print_shourong.client like '%$kh%')
                                    AND(print_shourong.client like '%$kh%')AND(print_shourong.client_wuliao_number like '%$khwl%') ORDER BY print_card.MCG_wuliao_number";
                        $result_date = mysqli_query($conn, $sql_date);
                        if(!mysqli_num_rows($result_date)){
                                        echo "<tr align='left'>" .
                                        "<td colspan=12><font size='2'>没有找到相关的数据！</font></td>"."</tr>" ;
                        }else{
                            while ($row = mysqli_fetch_assoc($result_date)) {
                                    echo
                                        "<tr align='center'>
                                            <td width='10%'><font size='2'>" . $row["client"] . "</font></td>
                                            <td width='16%'><font size='2'>" . $row["client_wuliao_number"] . " </font></td>
                                            <td width='25%'><font size='2'>" . $row["MCG_wuliao_name"] . "</font></td>
                                            <td width='7%'><font size='2'>" . $row["order_quantity"] . "</font></td>
                                            <td width='13%'><font size='2'>".$row["arrive_date"]."</font></td>
                                            <td width='9%' align='center'><font size='2'>" . $row["cangku_name"] . "</font></td>
                                            <td width='17%'><font size='2'>" . $row["MCG_wuliao_number"] . "</font></td>                            
                                            <td width='3%' align='center'><font size='2'><input type=checkbox name=checkb[] value=".$row['id1']."></font></td>    
                                        </tr>";
                            }
                        }
                    }else{
                        $sql_date = "select id1,arrive_date,print_card.MCG_wuliao_number,client,client_wuliao_number,MCG_wuliao_name,order_quantity,cangku_name
                                    from print_card LEFT JOIN print_shourong ON (print_card.MCG_wuliao_number=print_shourong.MCG_wuliao_number)AND (print_card.cangku=print_shourong.client)
                                    where (arrive_date between '$startdate' and '$enddate')AND(print_card.cangku ='$cang') AND (print_card.MCG_wuliao_number like '%$mcgwl%')
                                    AND(print_shourong.client like '%$kh%')AND(print_shourong.client like '%$kh%')AND(print_shourong.client_wuliao_number like '%$khwl%') ORDER BY print_card.MCG_wuliao_number";
                        $result_date = mysqli_query($conn, $sql_date);
                        if(!mysqli_num_rows($result_date)){
                                        echo "<tr align='left'>" .
                                        "<td colspan=12><font size='2'>没有找到相关的数据！</font></td>"."</tr>" ;
                        }else{
                            while ($row = mysqli_fetch_assoc($result_date)) {
                                    echo
                                        "<tr align='center'>
                                            <td width='10%'><font size='2'>" . $row["client"] . "</font></td>
                                            <td width='16%'><font size='2'>" . $row["client_wuliao_number"] . " </font></td>
                                            <td width='25%'><font size='2'>" . $row["MCG_wuliao_name"] . "</font></td>
                                            <td width='7%'><font size='2'>" . $row["order_quantity"] . "</font></td>
                                            <td width='13%'><font size='2'>" . $row["arrive_date"] . "</font></td>
                                            <td width='9%' align='center'><font size='2'>" . $row["cangku_name"] . "</font></td>
                                            <td width='17%'><font size='2'>" . $row["MCG_wuliao_number"] . "</font></td>                            
                                            <td width='3%' align='center'><font size='2'><input type=checkbox name=checkb[] value=".$row['id1']."></font></td>   
                                        </tr>";
                            }
                        }
                    }
                    $conn->close();
                ?>
        </table>
        </div>
    </form>

</body>
</html>