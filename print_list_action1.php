<!DOCTYPE html>
<html>
    <style>
        .div-2{float:left; width:103mm; height:74.25mm;border:0px solid #ff0000
        }
        .div-1{page-break-after: always;} /*强制分页*/
        body{font-family:宋体;font-weight:bold}
    </style>

<head>
    <title>唛头票据打印</title>

    <script type="text/javascript" src="js/jquery3-3-1.min.js"></script>
    <script type="text/javascript" src="js/jquery-barcode.js"></script>
    <script type="text/javascript" src="js/qrious.js"></script>
    <script type="text/javascript" src="js/nocopy.js"></script>
</head>
<body>
<div style="margin-left:auto;margin-right:auto;width:209mm;">
<?php

    header("content-type:text/html;charset=utf-8");
    require 'conn_data.php';
    //传递选中的品番
    $num_id = implode(',',$_POST['checkb']);

    //根据选中的id1 查询数据
    $sql_checkb = "select id1,client_wuliao_number,print_card.MCG_wuliao_number,MCG_wuliao_name,order_quantity,arrive_date,jiaohuo_date,shourong,simple_number 
                    FROM print_card LEFT JOIN print_shourong ON (print_card.MCG_wuliao_number=print_shourong.MCG_wuliao_number) AND (print_card.cangku=print_shourong.client)
                    where id1 IN($num_id) ORDER BY print_card.MCG_wuliao_number";
    $result_checkb = mysqli_query($conn,$sql_checkb);
    while ($row = mysqli_fetch_array($result_checkb)){
        if($row['shourong'] == 0){
            echo "次品番收容数为0，无法统计输出！";
            continue;
        }
        $b = ceil($row['order_quantity']/$row['shourong']); //包装箱数
        $a = $b%8;
        $jiaohuo_date= str_replace("-","",$row['jiaohuo_date']); //去除日期的“-”符号

        if(8-$a == 8 ||8-$a == 0) {         //能被8整除的
            for($i=1;$i<=$b;$i++) {
                if($i%8==0){
                    echo  "<div class='div-2' >
                        <table align='center' width='96%' border='0' cellspacing='6' cellpadding='0' ><tr><td></td></tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            <tr><td align='left' STYLE='font-size: 16px'>现货标签 </td>
                                <td align='right' STYLE='font-size: 16px'>广东三井汽车配件有限公司</td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            
                             <tr><td ><table><tr><td align='left' style='font-size: 24px'>".$row['MCG_wuliao_number']."</td></tr><tr><td align='left' style='font-size: 20px'>".$row['MCG_wuliao_name']."</td></tr></table></td>
                                <td align='right'><img id='".$row['MCG_wuliao_number']."-".$row['id1']."-".$i."'></td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='15%' style='font-size: 13px'>客户<br>物料</td>
                                <td id='".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$i."'></td>
                                <td align='right' style='font-size: 26px'>".$row['simple_number']."</td>
                            </tr>
                            <tr><td align='left' style='font-size: 11px'>数量</td>
                                <td height='15%' align='left' style='font-size: 16px'>".(($row['shourong']>$row['order_quantity'])?$row['order_quantity']: $row['shourong']) . "</td>
                            </tr></table> 
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >                          
                            <tr><td align='left' style='font-size: 11px'>交货指示日期：</td>
                                <td height='10%' align='left' width='70%'>" . $row['jiaohuo_date'] . "</td>
                            </tr></table>
                        <table align='center' width='96%' border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='80mm' id='S".$row['MCG_wuliao_number'].$row['id1']."-".$i."'></td>
                                <td align='right' style='font-size: 12px'>".$i."/".$b."</td>
                            </tr>                            
                         </table></div>".
                        "<div class='div-1' ></div>";//web打印强制分页
                    $str1 = "S".$row["MCG_wuliao_number"]."/".$row['shourong'].dechex($i).$jiaohuo_date."/MCG2020/$".$row["client_wuliao_number"]."$";
                    echo "<script> 
                            //调用qrious制作二维码 
                            var qr = new QRious({element:document.getElementById('".$row['MCG_wuliao_number']."-".$row['id1']."-".$i."'),size:66,level:'M',value:'$str1'});

                            //制作条形码 (运用函数去除空格)
                            $(function(){
                                $('#".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$i."').barcode('".$row['client_wuliao_number']."', 'code128', {barWidth:1, barHeight:28,showHRI: true,addQuietZone: false});  
                            }); 
                            //制作长条形码
                            $(function(){
                                $('#S".$row['MCG_wuliao_number'].$row['id1']."-".$i."').barcode('S".$row['MCG_wuliao_number']."/".$row['shourong'].dechex($i)."', 'code128', {barWidth:1, barHeight:30,showHRI: false,moduleSize: 10,addQuietZone: false});  
                            });  
                        </script>";

                }else {
                    echo "<div class='div-2' >
                        <table align='center' width='96%' border='0' cellspacing='6' cellpadding='0' ><tr><td></td></tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            <tr><td align='left' STYLE='font-size: 16px'>现货标签 </td>
                                <td align='right' STYLE='font-size: 16px'>广东三井汽车配件有限公司</td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            
                             <tr><td ><table><tr><td align='left' style='font-size: 24px'>".$row['MCG_wuliao_number']."</td></tr><tr><td align='left' style='font-size: 20px'>".$row['MCG_wuliao_name']."</td></tr></table></td>
                                <td align='right'><img id='".$row['MCG_wuliao_number']."-".$row['id1']."-".$i."'></td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='15%' style='font-size: 13px'>客户<br>物料</td>
                                <td id='".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$i."'></td>
                                <td align='right' style='font-size: 26px'>".$row['simple_number']."</td>
                            </tr>
                            <tr><td align='left' style='font-size: 11px'>数量</td>
                                <td height='15%' align='left' style='font-size: 16px'>" .(($row['shourong']>$row['order_quantity'])?$row['order_quantity']: $row['shourong']) . "</td>
                            </tr></table> 
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >                          
                            <tr><td align='left' style='font-size: 11px'>交货指示日期：</td>
                                <td height='10%' align='left' width='70%'>" . $row['jiaohuo_date'] . "</td>
                            </tr></table>
                        <table align='center' width='96%' border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='80mm' id='S".$row['MCG_wuliao_number'].$row['id1']."-".$i."'></td>
                                <td align='right' style='font-size: 12px'>".$i."/".$b."</td>
                            </tr>                            
                         </table></div>";
                    $str1 = "S".$row["MCG_wuliao_number"]."/".$row['shourong'].dechex($i).$jiaohuo_date."/MCG2020/$".$row["client_wuliao_number"]."$";
                    echo "<script>                 
                          //调用qrious制作二维码                           
                            var qr = new QRious({element:document.getElementById('".$row['MCG_wuliao_number']."-".$row['id1']."-".$i."'),size:66,level:'M',value:'$str1'});
                             
                            //制作条形码
                            $(function(){
                                $('#".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$i."').barcode('".$row['client_wuliao_number']."', 'code128', {barWidth:1, barHeight:28,showHRI: true,addQuietZone: false});  
                            }); 
                            //制作长条形码
                            $(function(){
                                $('#S".$row['MCG_wuliao_number'].$row['id1']."-".$i."').barcode('S".$row['MCG_wuliao_number']."/".$row['shourong'].dechex($i)."', 'code128', {barWidth:1, barHeight:30,showHRI: false,moduleSize: 10,addQuietZone: false});  
                            });  
                        </script>";
                }
            }




        }else{  //不能被8整除的

            for($j=1;$j<=$b;$j++){
                if($j%8==0) {
                    echo "<div class='div-2'>
                        <table align='center' width='96%' border='0' cellspacing='6' cellpadding='0' ><tr><td></td></tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            <tr><td align='left' STYLE='font-size: 16px'>现货标签 </td>
                                <td align='right' STYLE='font-size: 16px'>广东三井汽车配件有限公司</td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            
                             <tr><td ><table><tr><td align='left' style='font-size: 24px'>".$row['MCG_wuliao_number']."</td></tr><tr><td align='left' style='font-size: 20px'>".$row['MCG_wuliao_name']."</td></tr></table></td>
                                <td align='right'><img id='".$row['MCG_wuliao_number']."-".$row['id1']."-".$j."'> </td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='15%' style='font-size: 13px'>客户<br>物料</td>
                                <td id='".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$j."'></td>
                                <td align='right' style='font-size: 26px'>".$row['simple_number']."</td>
                            </tr>
                            <tr><td align='left' style='font-size: 11px'>数量</td>
                                <td height='15%' align='left' style='font-size: 16px'>" .(($row['shourong']>$row['order_quantity'])?$row['order_quantity']: $row['shourong']) . "</td>
                            </tr></table> 
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >                          
                            <tr><td align='left' style='font-size: 11px'>交货指示日期：</td>
                                <td height='10%' align='left' width='70%'>" . $row['jiaohuo_date'] . "</td>
                            </tr></table>
                        <table align='center' width='96%' border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='80mm' id='S".$row['MCG_wuliao_number'].$row['id1']."-".$j."'></td>
                                <td align='right' style='font-size: 12px'>".$j."/".$b."</td>
                            </tr>                            
                         </table></div>".
                        "<div class='div-1' ></div>";//web打印强制分页
                    $str2 = "S".$row["MCG_wuliao_number"]."/".$row['shourong'].dechex($j).$jiaohuo_date."/MCG2020/$".$row["client_wuliao_number"]."$";
                    echo "<script>                 
                          //调用qrious制作二维码                           
                            var qr = new QRious({element:document.getElementById('".$row['MCG_wuliao_number']."-".$row['id1']."-".$j."'),size:66,level:'M',value:'$str2'});  
                            //制作条形码
                            $(function(){
                                $('#".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$j."').barcode('".$row['client_wuliao_number']."', 'code128', {barWidth:1, barHeight:28,showHRI: true,addQuietZone: false});  
                            }); 
                            //制作长条形码
                            $(function(){
                                $('#S".$row['MCG_wuliao_number'].$row['id1']."-".$j."').barcode('S".$row['MCG_wuliao_number']."/".$row['shourong'].dechex($j)."', 'code128', {barWidth:1, barHeight:30,showHRI: false,moduleSize: 10,addQuietZone: false});  
                            });  
                        </script>";

                }else{
                    echo "<div class='div-2'>
                        <table align='center' width='96%' border='0' cellspacing='6' cellpadding='0' ><tr><td></td></tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            <tr><td align='left' STYLE='font-size: 16px'>现货标签 </td>
                                <td align='right' STYLE='font-size: 16px'>广东三井汽车配件有限公司</td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='6' cellpadding='0' >
                            
                             <tr><td ><table><tr><td align='left' style='font-size: 24px'>".$row['MCG_wuliao_number']."</td></tr><tr><td align='left' style='font-size: 20px'>".$row['MCG_wuliao_name']."</td></tr></table></td>
                                <td align='right'><img id='".$row['MCG_wuliao_number']."-".$row['id1']."-".$j."'></td>
                            </tr></table>
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='15%' style='font-size: 13px'>客户<br>物料</td>
                                <td id='".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$j."'></td>
                                <td align='right' style='font-size: 26px'>".$row['simple_number']."</td>
                            </tr>
                            <tr><td align='left' style='font-size: 11px'>数量</td>
                                <td height='15%' align='left' style='font-size: 16px'>" .(($row['shourong']>$row['order_quantity'])?$row['order_quantity']: $row['shourong']) . "</td>
                            </tr></table> 
                        <table align='center' width=96% border='0' cellspacing='4' cellpadding='0' >                          
                            <tr><td align='left' style='font-size: 11px'>交货指示日期：</td>
                                <td height='10%' align='left' width='70%'>" . $row['jiaohuo_date'] . "</td>
                            </tr></table>
                        <table align='center' width='96%' border='0' cellspacing='4' cellpadding='0' >
                            <tr><td align='left' width='80mm' id='S".$row['MCG_wuliao_number'].$row['id1']."-".$j."'></td>
                                <td align='right' style='font-size: 12px'>".$j."/".$b."</td>
                            </tr>                            
                         </table></div>";
                    $str2 = "S".$row["MCG_wuliao_number"]."/".$row['shourong'].dechex($j).$jiaohuo_date."/MCG2020/$".$row["client_wuliao_number"]."$";
                    echo "<script>                 
                           //调用qrious制作二维码                         
                            var qr = new QRious({element:document.getElementById('".$row['MCG_wuliao_number']."-".$row['id1']."-".$j."'),size:66,level:'M',value:'$str2'});  
                            //制作条形码
                            $(function(){
                                $('#".str_replace(" ","",$row['client_wuliao_number'])."-".$row['id1']."-".$j."').barcode('".$row['client_wuliao_number']."', 'code128', {barWidth:1, barHeight:28,showHRI: true,addQuietZone: false});  
                            }); 
                            //制作长条形码
                            $(function(){
                                $('#S".$row['MCG_wuliao_number'].$row['id1']."-".$j."').barcode('S".$row['MCG_wuliao_number']."/".$row['shourong'].dechex($j)."', 'code128', {barWidth:1, barHeight:30,showHRI: false,moduleSize: 10,addQuietZone: false});  
                            });  
                        </script>";
                }
            }
            for($k=$b+1;$k<=$b+8-$a;$k++){
                if($k%8==0){
                    echo "<div class='div-2' >
                        </div>". "<div class='div-1' ></div>";//web打印强制分页
                }else {
                    echo "<div class='div-2''>
                        </div>";
                }
            }

        }

    }
    $conn->close();
?>
</div>
</body>
</html>