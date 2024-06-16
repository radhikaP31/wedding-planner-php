<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script src="validation/js/jquery-latest.js"></script>
<script src="validation/js/jquery.validate.min.js"></script>
<script  src="validation/js/script.js"></script>
<link href="validation/css/bootstrap.css" rel="stylesheet"> 
<link href="css/style.css" rel="stylesheet">
<!--<script>
function showsecurityque(str)
{
		if (str=="")
		{
  			document.getElementById("drpsecurityque").innerHTML="";
			//document.getElementById("rate").innerHTML="";
			return;
 		}
		if (window.XMLHttpRequest)
		{// code for IE7+, Firefox, Chrome, Opera, Safari
 			 xmlhttp=new XMLHttpRequest();
  		}
		else
  		{// code for IE6, IE5
  			xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  		}
		xmlhttp.onreadystatechange=function()
  		{
  			if (xmlhttp.readyState==4 && xmlhttp.status==200)
    		{
    			document.getElementById("drpsecurityque").innerHTML=xmlhttp.responseText;
    		}
  		}
  xmlhttp.open("GET","getsecurityque.php?q="+str,true);
  xmlhttp.send();
}
</script>-->
</head>

<body>
<?php
include_once("connection.php");
$c=new connection();
$c->connect();
if(isset($_REQUEST["submit"]))
{
$c->sql="select l.password,r.phone_no from login l,registration r where l.user_name='".$_REQUEST["txtuser"]."' and l.security_id=".$_REQUEST["drpsecurity"]." and l.answer='".$_REQUEST["txtans"]."' and l.regi_id=r.regi_id";
$c->select_query($c->sql);
$row=mysqli_fetch_array($c->res);

$str="http://mobi1.blogdns.com/apisms/SMSSenders.aspx?UserID=KSMSCIT&UserPass=123456&Message=".$row[0]."&MobileNo=".$row[1]."&GSMID=Indot";
echo "<a href='$str'>Click here to get password on your mobile</a>";
}
?>
<form name="frm" action="" method="post" id="forgot_password">
<table width="450" align="center">
    <tr>
		<td>
  		<fieldset>
		<legend><font size="+1" color="#B9005C">FORGOT PASSWORD</font></legend>
		<table>
  <tr>
    <td><font size="+1" color="#666666" >User&nbsp;Name</font></td>
    <td><input type="text" name="txtuser"  id="txtuname" placeholder="Username" autocomplete="off" style="width:400px"/></td>
  </tr>
   <tr>
   <td><font size="+1" color="#666666" >Security&nbsp;Question</font></td>
    <td><select name="drpsecurity" style="width:400px">
	<option value="0">--select---</option>
	<?php
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	$c->sql="select * from security";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
	echo "<option value=".$row[0].">".$row[1]."</option>";
	}
	?>
	</select>
	</td>
  </tr>
  <tr>
  <td><font size="+1" color="#666666" >Answer</font></td>
  <td><input type="text" name="txtans" placeholder="Answer" autocomplete="off"style="width:400px"/></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="submit" value="SUBMIT"/></td>
    
  </tr>
  
 </table>
</fieldset>
</table>
</form>
</body>
</html>
