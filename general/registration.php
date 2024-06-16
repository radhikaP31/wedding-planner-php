
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script src="validation/js/jquery-latest.js"></script>
<script src="validation/js/jquery.validate.min.js"></script>
<script  src="validation/js/script.js"></script>
<link href="validation/css/bootstrap.css" rel="stylesheet"> 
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
<table width="400" align="center">
    <tr>
		<td>
  		<fieldset>
		<legend>REGISTRATION</legend>
		<table>
  <tr>
    <td>First&nbsp;Name</td>
    <td><input type="text" name="txtfname" placeholder="First Name" autocomplete="off" /></td>
  </tr>
  <tr>
    <td>Last&nbsp;Name</td>
    <td><input type="text" name="txtlname" placeholder="Last Name" autocomplete="off" /></td>
  </tr>
  <tr>
    <td>Address</td>
    <td><textarea cols="5" rows="5" name="txtadd" placeholder="Address" autocomplete="off"></textarea></td>
  </tr>
  <tr>
    <td>State&nbsp;Name</td>
    <td><select name="drpstate" onchange="showcity(this.value)">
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
    <td>City&nbsp;Name</td>
    <td><select id="drpcity" name="drpcity">
			
		</select></td>
  </tr>
  <tr>
    <td>Pincode</td>
    <td><input type="text" name="txtpincode" placeholder="Pincode" autocomplete="off"/></td>
  </tr>
  
  <tr>
    <td>Phone&nbsp;No.</td>
    <td><input type="text" name="txtphn" placeholder="Phone No" autocomplete="off" /></td>
  </tr>
 
  <tr>
    <td>Email&nbsp;Id</td>
    <td><input type="text" name="txtemailid" placeholder="Email Address" autocomplete="off" /></td>
  </tr>
  <tr>
    <td>User&nbsp;Name</td>
    <td><input type="text" name="txtuname" placeholder="Username" autocomplete="off" /></td>
  </tr>
  <tr>
    <td>Password</td>
    <td><input type="password" name="txtpwd" placeholder="Password" autocomplete="off" /></td>
  </tr>
  <tr>
    <td>Security&nbsp;Question</td>
    <td><select name="drpsecurityque">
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
    <td>Answer</td>
    <td><input type="text" name="txtanswer" placeholder="Answer" autocomplete="off" /></td>
  </tr>
   <tr>
 

   <td>
   Write the following word</td>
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
	<input type="text" name="captcha" id="captcha-form" autocomplete="off" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btnsubmit" value="Submit"/></td>
  </tr>
 
  </table>
  </fieldset>
</table>

</form>
</body>
</html>
