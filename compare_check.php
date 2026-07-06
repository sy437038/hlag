<meta http-equiv="X-UA-Compatible" content="IE=EmulateIE8" >

<title>生产线-两点照合</title>

<script language="javascript">
    
	function checkPass(){
				var pwd1=document.getElementById("scx").value;
				var pwd2=document.getElementById("yppf").value;
				if(pwd1!=pwd2){
					document.getElementById("errorpwd").style.display = "block";
					alert("两次品番不一致");
					window.location.reload();
				}else{					
					window.location.reload();
				}
	}
	
	function focusNextInput(thisInput){
          var inputs = document.getElementsByTagName("input");
          for(var i = 0;i<inputs.length;i++){
            // 如果是最后一个，则焦点回到第一个
            if(i==(inputs.length-1)){
              inputs[0].focus();
              break;
            }else if(thisInput == inputs[i]){
              inputs[i+1].focus();
              break;
            }
          }
      }  


</script>

</head>
<body topmargin="0" leftmargin="0" rightmargin="0" onLoad="document.getElementById('scx').focus();">
<table border="1" width="215" height="268" style="border-collapse: collapse; border-style: dotted; border-width: 0px" bordercolor="#333333" cellspacing="0" cellpadding="0">
    <tr>
        <td>
            <table border="0" width="100%" height="96%" cellspacing="0" cellpadding="0">

                
                    <tr>
                        <td  align="center" height="10"><b>

                                两点照合
                        </td>
                        <td  align="right" height="12"><b>
                                <font color="#FF0000" size="2"></font></b></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center" height="48"><b>
                                <font color="#FF0000" size="5">生产样品扫描</font></b></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center" height="57"><input type="text" name="scx" id="scx" size="20" style="background-color:#FFFFCC;font-size:18px;" onkeypress="if(event.keyCode==13) focusNextInput(this);" ></td>
                    </tr>

                    <tr>
                        <td colspan="2" align="center" height="48"><b><font color="#FF0000" size="5">实物样品扫描</font></b></td>
                    </tr>
                    <tr>
                        <td colspan="2" align="center" height="57"><input type="text" name="yppf" id="yppf" size="20" style="background-color:#FFFFCC;font-size:18px;" onChange="checkPass();">
						<span id="errorpwd" style="display:none; color:#CC0000">两次输入品番不一致</span></td>
                    </tr>
                    <tr>
                        <td align="center" colspan="2">

                        </td>
                    </tr>
            </table>
        </td>
    </tr>
</table>
