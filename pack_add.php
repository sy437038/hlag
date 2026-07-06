<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="Content-Language" content="zh-cn">
    <title>新增品番</title>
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
        function is_insert(){
            if(confirm("是否要新增该品番吗？")){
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
                    <font face="黑体" size=6 style="font-weight:bold;" >新增数据</font>
                </font>
            </td>
        </tr>
    </table>
        <form name="insert1" method="post" action="pack_insert.php" onsubmit="return is_insert();">
            <table width="100%" cellspacing="2" cellpadding="2" align="center">

                <tr>
                    <td><font size="4" face="宋体"><b>客户代码:</b></font></td>
                    <td><input type="text" name="cl" autocomplete="off" style="width: 200px; font-size: 14pt" onfocus="return txtFocus();" onblur="return txtBlur();" value=""></td>
                    <td><font size="4" face="宋体"><b>MCG品番:</b></font></td>
                    <td><input type="text" name="MCG_no" autocomplete="off" style="width: 200px; font-size: 14pt" onfocus="return txtFocus();" onblur="return txtBlur();" value=""></td>
                    <td ><font size="4" face="宋体"><b>客户品番:</b></font></td>
                    <td><input type="text" name="cl_no" autocomplete="off" style="width: 200px; font-size: 14pt" onfocus="return txtFocus();" onblur="return txtBlur();" value=""></td>
                    <td align="center"></td>
                </tr>
                <tr>
                    <td><font size="4" face="宋体"><b>仓库名称：</b></font></td>
                    <td><input type='text' name='cangk' autocomplete="off" style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=""></td>
                    <td><font size="4" face="宋体"><b>简号：</b></font></td>
                    <td><input type='text' name='simple_no' autocomplete="off" style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=""></td>
                    <td ><font size="4" face="宋体"><b>创建时间：</b></font></td>
                    <td style="color: #c60f0f">自动获取</td>
                    <td align="center"></td>
                </tr>
                <tr>
                    <td><font size="4" face="宋体"><b>包装数：</b></font></td>
                    <td><input type='text' name='shr' autocomplete="off" style='width: 80px; font-size: 14pt' onfocus='retur txtFocus();' onblur='return txtBlur();' value=""></td>
                    <td><font size="4" face="宋体"><b>托盘数：</b></font></td>
                    <td><input type='text' name='packs' autocomplete="off" style='width: 100px; font-size: 14pt' onfocus='retur txtFocus();' onblur='return txtBlur();' value=""></td>
                    <td><b>ID号:</b></td>
                    <td style="color: #c60f0f">自动获取</td>
                    <td><input type="submit" name="Submit" value="新增" style="width:80px;height:26px;background-color:#FFCCCC;font-family: 宋体; font-size: 13pt;" onmouseover="this.style.backgroundColor='#00CC66';" onmouseout="this.style.backgroundColor='#FFCCCC';"></td>
                </tr>
            </table>
        </form>



</div>
<!--最外框结束-->
</body>
</html>
