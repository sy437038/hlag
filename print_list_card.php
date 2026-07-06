
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html" charset="UTF-8">
    <title>唛头打印界面</title>

    <link rel="stylesheet" type="text/css" href="css/jquery-ui.css" />
	<link rel="stylesheet" type="text/css" href="css/radio.css" />
	<script src="js/jquery.js"></script>
  	<script src="js/jquery-ui.js"></script>
    <script src="js/riqi.js"></script>
    <script src="js/tongbu.js"></script>
    <style>
        td { font-family: "宋体"; font-size:9pt}.style3 {color: #000000; font-weight: bold;}
        .annu:active{background: #5cb85c}
    </style>

</head>
<body topmargin="10"  >
<div style="margin-left:auto;margin-right:auto;width:1018px; ">
    <table width="1024">
    <tr><td width="10%"></td>
        <td width="80%">
            <p align="center">
              <font size="6" >出货两品票打印</font></td>
        <td width="10%" align="right" style="vertical-align: bottom"><button style="color: #00b3e0" onclick="foo()" class="annu" >同步</button></td>
    </tr></table>

<table width="1020px">
        <tr><td>
            <table width="1020px" border="1" align="center"  cellpadding="0" cellspacing="1" bgcolor="#dddddd">
                <form name="f1" id="f1" method="POST" action="chaxun.php" onsubmit="date_check()" target="box">

                    <tr>
                        <td  align=left>
                            <font size=2> &nbsp;MCG品番:</font>
                            <input type=text name=mcgwl value="" autocomplete="off" style="font-family:宋体; color: #c60f0f; font-weight: bold; font-size: 10pt; width: 180px">
						</td>
                        <td  align=left>
                            <font size=2>&nbsp;客户品番:</font>
                            <input type=text name=khwl value="" autocomplete="off" style="font-family:宋体; color: #c60f0f; font-weight: bold; font-size: 12pt; width: 150px">
                        </td>
                        <td  align=left>
                            <font size=2>&nbsp;到货日期从:</font>
                            <input name="startday" type="text" id="startday" maxlength="15" value="<?php echo date("Y-m-d"); ?>"  style="font-family:宋体; color: #0e84b5; font-weight: bold; font-size: 11pt; width: 100px">
                        <td  align=left>
                            <font size=2>&nbsp;到货日期到:</font>
                            <input name="endday" type="text" id="endday" maxlength="15" value="<?php echo date("Y-m-d",strtotime("+2day")); ?>"  style="font-family:宋体; color: #0e84b5; font-weight: bold; font-size: 11pt; width: 100px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        </td>
                        <td   rowspan=2 align=center>
                            <input type=submit name="chaxun" id="chaxun" value="查询"  >
                        </td>
                    </tr>

                    <tr>
                        <td  align=left>&nbsp;全部<input type="radio" name="cang" value="" checked>
                             广州仓<input type="radio" name="cang" value="CK-CK10" >
                            &nbsp;天津仓<input type="radio" name="cang" value="CK-CK20">
                            &nbsp;武汉仓<input type="radio" name="cang" value="CK-CK30">
                        </td>
                        <td  align=left>
                            <font size=2>&nbsp;到货港（替换）:</font>
                            <input type=text name=TH_port width=6 size="9" value="" autocomplete="off" style="font-family:宋体; color: #c60f0f; font-weight: bold; font-size: 10pt; width: 113px">
                        </td>
                        <td  align=left>
                            <font size=2>&nbsp;到货港:</font>
                            <input type=text name=port width=6 size="9" value="" autocomplete="off" style="font-family:宋体; color: #c60f0f; font-weight: bold; font-size: 10pt; width: 100px">
                        </td>
                        <td  align=left>
                            <font size=2>&nbsp;客户:</font>
                            <input type=text name=khpo width=8 size="12" value="" autocomplete="off" style="font-family:宋体; color: #c60f0f; font-weight: bold; font-size: 10pt; width: 120px">
                        </td>
                    </tr>

                </form>
            </table>
        </td></tr>
        <tr><td>
               <iframe name="box" src="chaxun.php"  frameborder=0 width="100%" scrolling="no" height="600" >
                </iframe>
        </td></tr>
  </table>
</div>
</body>
</html>

