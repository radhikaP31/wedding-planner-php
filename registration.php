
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

<script type="text/javascript" language="javascript">
function showcity(str)
{
		if (str=="")
		{
  			document.getElementById("drpcity").innerHTML="";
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
    			document.getElementById("drpcity").innerHTML=xmlhttp.responseText;
    		}
  		}
  xmlhttp.open("GET","getcity.php?q="+str,true);
  xmlhttp.send();
}
	

</script>
<style type="text/css">
/*body { font-family: sans-serif; font-size: 0.8em; padding: 20px; }*/
#result { border: 1px solid green; width: 300px; margin: 0 0 35px 0; padding: 10px 20px; font-weight: bold; }
#change-image { font-size: 0.8em; }
</style>

</head>
<body onload="document.getElementById('captcha-form').focus()">
 <?php
/** Validate captcha */
 /*session_start(); 
if (!empty($_REQUEST["captcha"])) {
    if (empty($_SESSION["captcha"]) || trim(strtolower($_REQUEST["captcha"])) != $_SESSION["captcha"]) {
        $captcha_message = "Invalid captcha";
        $style = "background-color: #FF606C";
    } else {
        $captcha_message = "Valid captcha";
        $style = "background-color: #CCFF99";
    }

    $request_captcha = htmlspecialchars($_REQUEST["captcha"]);

    echo "
        <div id='result' style='".$style."'>
        <h2>$captcha_message</h2>
        <table>
        <tr>
            <td>Session CAPTCHA:</td>
            <td>{$_SESSION["captcha"]}</td>
        </tr>
        <tr>
            <td>Form CAPTCHA:</td>
            <td>$request_captcha</td>
        </tr>
        </table>
        </div>";

    unset($_SESSION["captcha"]);
}
*/

?>

<form name="frmregi" action="insert_regi.php" method="post" id="registration">
<table width="600" align="center">
    <tr>
		<td>
  		<fieldset>
		<legend><font size="+1" color="#B9005C"><b>REGISTRATION</b></font></legend></legend>
		<table>
  <tr>
    <td><font size="+1" color="#666666" >First&nbsp;Name</font></td>
    <td><input type="text" name="txtfname" placeholder="First Name" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Last&nbsp;Name</font></td>
    <td><input type="text" name="txtlname" placeholder="Last Name" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Address</font></td>
    <td><textarea cols="5" rows="5" name="txtadd" placeholder="Address" autocomplete="off" style="width:400px"></textarea></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >State&nbsp;Name</font></td>
    <td><select name="drpstate" onchange="showcity(this.value)" style="width:400px">
	<option value="0">--select--</option>
	<?php
	
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	$c->sql="select * from state ORDER BY `state_name` ASC";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
	echo "<option value=".$row[0].">".$row[1]."</option>";
	}
	?>
	</select></td>
  </tr>
 <!-- <tr>
    <td>City_Name</td>
    <td><div id="drpcity"></div></td>
  </tr>-->
  <tr>
    <td><font size="+1" color="#666666" >City&nbsp;Name</font></td>
    <td><select id="drpcity" name="drpcity" style="width:400px">
			<option value="0">--select--</option>
		</select></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Pincode</font></td>
    <td><input type="text" name="txtpincode" placeholder="Pincode" autocomplete="off" style="width:400px"/></td>
  </tr>
  
  <tr>
    <td><font size="+1" color="#666666" >Phone&nbsp;No.</font></td>
    <td><input type="text" name="txtphn" placeholder="Phone No" autocomplete="off" style="width:400px"/></td>
  </tr>
 
  <tr>
    <td><font size="+1" color="#666666" >Email&nbsp;Id</font></td>
    <td><input type="text" name="txtemailid" placeholder="Email Address" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >User&nbsp;Name</font></td>
    <td><input type="text" name="txtuname" placeholder="Username" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Password</font></td>
    <td><input type="password" name="txtpwd" placeholder="Password" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Security&nbsp;Question</font></td>
    <td><select name="drpsecurityque" style="width:400px">
	<option value="0">--select--</option>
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
	</select></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Answer</font></td>
    <td><input type="text" name="txtanswer" placeholder="Answer" autocomplete="off" style="width:400px"/></td>
  </tr>
   <tr>
 

   <td>
   <font size="+1" color="#666666" >Write the following word</font></td>
  	<td>
  	<img src="cool-php-captcha-0.3.1/captcha.php" id="captcha"/>
	<br/></td>
	</tr>
	<tr>
		<td></td>
	<td>
	<a href="#" onclick="
    document.getElementById('captcha').src='cool-php-captcha-0.3.1/captcha.php?'+Math.random();
    document.getElementById('captcha-form').focus();"
    id="change-image">Not readable? Change text.</a><br />
	<input type="text" name="captcha" id="captcha-form" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btnsubmit" value="SUBMIT"/></td>
  </tr>
 
  </table>
  </fieldset>
</table>

</form>
</body>
</html>
