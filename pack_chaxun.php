<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="Content-Language" content="zh-cn">
    <title></title>
    <style>
        /*超链接字体变色*/
        a:link{color: #000000}
        a:visited{color: #0000cc}
        a:hover{color: #c60f0f}
        a{text-decoration: none}
    </style>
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
        function is_del(){
            if(confirm("确定要删除该记录？")){
                return true;
            }else{
                return false;
            }
        }

    </script>

</head>
<body>

<table border="1" width="100%" bordercolor="#333333" cellspacing="0" cellpadding="2">

    <tr>
        <td width='12%' align="center" nowrap><font size="3" face="宋体">客户代码</font></td>
        <td width='23%' align="center" nowrap><font size="3" face="宋体c">MCG品番</font></td>
        <td width='22%' align="center" nowrap><font size="3" face="宋体">客户品番</font></td>
        <td width='8%' align="center" nowrap><font size="3" face="宋体">仓库地点</font></td>
        <td width='5%' align="center" nowrap><font face="宋体">包装数</font></td>
        <td width='7%' align="center" nowrap><font face="宋体">托容数</font></td>
        <td width='8%' align="center" nowrap><font face="宋体">简号</font></td>
        <td width='15%' align="center" nowrap width="145"><font size="3" face="宋体">编辑</font></td>
    </tr>

    <tr><td colspan=6 height=5 onMouseOver="bgColor='#FF8899'" onMouseOut="bgColor='#ffffff'"></td></tr>
    <?php
        require 'conn_data.php';
        $pagesize=15;   // 每页显示数量
        if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };
        $start_from = ($page-1) * $pagesize;

        $cl = trim($_GET['cl']);
        $MCG_no = trim($_GET['MCG_no']);
        $cl_no = trim($_GET['cl_no']);
        $simple_no = trim($_GET['simple_no']);
        $cangk = trim($_GET['cangk']);

        if($MCG_no =='' && $cl_no =='' && $cl ==''&& $cangk ==''){
            $sql_pack = "select * from print_shourong ORDER BY timestamp desc LIMIT $start_from, $pagesize  ";
            $result_pack = mysqli_query($conn,$sql_pack);
            $rs_result = mysqli_query($conn,"select count(1) from print_shourong");
            while ($row=mysqli_fetch_assoc($result_pack)){
                echo"<tr>
                        <td align='center'>".$row['client']."</td>
                        <td align='center'>".$row['MCG_wuliao_number']."</td>
                        <td align='center'>".$row['client_wuliao_number']."</td>
                        <td align='center'>".$row['cangku_name']."</td>
                        <td align='center'>".$row['shourong']."</td>
                        <td align='center'>".$row['tuorong']."</td>
                        <td align='center'>".$row['simple_number']."</td>
                        <td align='center'><a href='pack_up.php?id=".$row['ID']."' target='_blank'><input type='button' value='编辑' style='font-size: 10pt'></a>
                            <a href='pack_del.php?id=".$row['ID']."' target='_self'><input type='button' onClick=\"return confirm('确定要删除该记录？');\" value='删除' style='font-size: 10pt'></a></td>
                    </tr>";
            }

        }else{
            $sql_pack = "select * from print_shourong where client like '%$cl%' AND MCG_wuliao_number like '%$MCG_no%' AND cangku_name like '%$cangk%' AND client_wuliao_number like '%$cl_no%' ORDER BY timestamp desc LIMIT $start_from, $pagesize";

            //$sql_pack = "select * from print_shourong where concat(client,MCG_wuliao_number,cangku_name,client_wuliao_number) like '%$cl%%$MCG_no%%$cangk%%$cl_no%' ORDER BY timestamp desc LIMIT $start_from, $pagesize";
            $result_pack = mysqli_query($conn,$sql_pack);
            $rs_result = mysqli_query($conn,"SELECT count(1) FROM print_shourong where client like '%$cl%' AND MCG_wuliao_number like '%$MCG_no%' AND cangku_name like '%$cangk%' AND client_wuliao_number like '%$cl_no%'"); //查询数据
            while ($row=mysqli_fetch_assoc($result_pack)){
                echo"<tr>
                        <td align='center'>".$row['client']."</td>
                        <td align='center'>".$row['MCG_wuliao_number']."</td>
                        <td align='center'>".$row['client_wuliao_number']."</td>
                        <td align='center'>".$row['cangku_name']."</td>
                        <td align='center'>".$row['shourong']."</td>
                        <td align='center'>".$row['tuorong']."</td>
                        <td align='center'>".$row['simple_number']."</td>
                        <td align='center'><a href='pack_up.php?id=".$row['ID']."' target='_blank'><input type='button' value='编辑' style='font-size: 10pt' ></a>
                            <a href='pack_del.php?id=".$row['ID']."' target='_self'><input type='button' onClick=\"return confirm('确定要删除该记录？');\" value='删除' style='font-size: 10pt'></a></td>
                    </tr>";
            }

        }
    ?>

</table>
<table width='98%' cellpadding="3" cellspacing="2">
    <tr><td>
            <?php

            //获取结果集的记录数
            $row = mysqli_fetch_row($rs_result);
            $recordcount=$row[0];
            //计算总页数
            if($recordcount==0){
                $pagecount=0;
                echo("当前页码：0/0</br>");
            }else if($recordcount<$pagesize ||$recordcount==$pagesize){
                $pagecount=1;//如果 记录 总数 量小 于 每页 显示 的 记录 数量， 则 只有 一页
                echo("当前页码：" . $page . "/" . $pagecount."</br>");
            }
            else if($recordcount%$pagesize==0){
                $pagecount=$recordcount/$pagesize;//如果 没有 余数， 则 页数 等于 总 记录 数量 除以 每页 显示 记录 的 数量
                echo("当前页码：" . $page . "/" . $pagecount."</br>");
            }else{
                $pagecount = (int)($recordcount / $pagesize) + 1;
                //取 记录 总数 量 不能 整除 每页 显示 记录 的 数量，
                // 则 页数 等于 总 记录 数量 除以 每页 显示 记录 数量 的 结果 取整 再加 1
                echo("当前页码：" . $page . "/" . $pagecount."</br>");
            }
            ?>
        </td>

        <td width="60mm" align="right"><?php  if($page==1){echo"首页";}else {echo("<a href=pack_chaxun.php?page=1&cl=".$cl."&MCG_no=".$MCG_no."&cl_no=".$cl_no."&cangk=".$cangk." >《首页</a>"); }?></td>
        <td width="70mm" align="right"><?php if($page==1){ echo"上一页"; }else{echo("<a href=pack_chaxun.php?page=".($page-1)."&cl=".$cl."&MCG_no=".$MCG_no."&cl_no=".$cl_no."&cangk=".$cangk."><上一页</a>");} ?></td>
        <td width="70mm" align="right"><?php if($page==$pagecount||$pagecount==0){echo"下一页";}else {echo("<a href=pack_chaxun.php?page=".($page+1)."&cl=".$cl."&MCG_no=".$MCG_no."&cl_no=".$cl_no."&cangk=".$cangk.">下一页></a>");} ?></td>
        <td width="50mm" align="right"><?php if($page==$pagecount||$pagecount==0){echo"尾页";}else {echo("<a href=pack_chaxun.php?page=".$pagecount."&cl=".$cl."&MCG_no=".$MCG_no."&cl_no=".$cl_no."&cangk=".$cangk.">尾页》</a>");} ?></td>
    </tr>
</table>

</body>
</html>