
<html>
<head>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>品番保质期管理</title>
    <script type="text/javascript">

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

    </script>
</head>
<body topmargin="10">
<!--最外框开始-->
<div name="fa" style="margin-left:auto;margin-right:auto;width:1024px; ">

    <table border="1" width="100%" align="center">
        <tr>
            <td colspan=6 align=center bgcolor=#000000>
                <font color="#FFFFFF">
                    <font face="黑体" size=6 style="font-weight:bold;" >托盘收容数设置</font>
                </font>
            </td>
        </tr>
    </table>
    <form name="f1" method="GET" action="pack_chaxun.php" target="pack">
    <table width="100%" cellspacing="2" cellpadding="2" align="center">

        <tr>
            <td><font size="4" face="宋体"><b>客户代码:</b></font></td>
            <td><input type="text" name="cl" autocomplete="off" style="width: 200px; font-size: 14pt" onfocus="return txtFocus();" onblur="return txtBlur();" value=""></td>
            <td><font size="4" face="宋体"><b>MCG品番:</b></font></td>
            <td><input type="text" name="MCG_no" autocomplete="off" style="width: 200px; font-size: 14pt" onfocus="return txtFocus();" onblur="return txtBlur();" value=""></td>
            <td ><font size="4" face="宋体"><b>客户品番:</b></font></td>
            <td><input type="text" name="cl_no" autocomplete="off" style="width: 200px; font-size: 14pt" onfocus="return txtFocus();" onblur="return txtBlur();" value=""></td>
            <td align="center"><a href="pack_add.php" target="_blank"><input type="button" name="bt1" value="新增" style="width:60px;height:22px;background-color:#00b3e0;font-family: 宋体; font-size: 12pt;"onmouseover="this.style.backgroundColor='#00CC66';" onmouseout="this.style.backgroundColor='#FFCCCC';"></a></td>
        </tr>
        <tr>
            <td><font size="4" face="宋体"><b>仓库名称：</b></font></td>
            <td><input type='text' name='cangk' autocomplete="off" style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=""></td>
            <td><font size="4" face="宋体"><b>简号：</b></font></td>
            <td><input type='text' name='simple_no' autocomplete="off" style='width: 100px; font-size: 14pt' onfocus='return txtFocus();' onblur='return txtBlur();' value=""></td>
            <td ><font size="4" face="宋体"><b></b></font></td>
            <td></td>
            <td align="center"><input type="submit" name="Submit" value="检索" style="width:80px;height:26px;background-color:#FFCCCC;font-family: 宋体; font-size: 13pt;" onmouseover="this.style.backgroundColor='#00CC66';" onmouseout="this.style.backgroundColor='#FFCCCC';"></td>
        </tr>

    </table>
    </form>

<iframe name="pack" src="pack_chaxun.php"  frameborder=0 width="100%" scrolling="no" height="600" >
</iframe>

</div>
<!--最外框结束-->
</body>
</html>
