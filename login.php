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
<!-- <link href="style1.css" rel="stylesheet">  -->
<!-- <link href="style1.css" rel="stylesheet" type="text/css" /> -->


</head>

<body>

<form name="frmlogin" action="login_alert.php" method="post" id="login">
	<table width="350" align="center">
    <tr>
		<td>
  		<fieldset>
		<legend><font size="+1" color="#B9005C"><b>LOGIN</b></font></legend>
		<table>
		<tr>
    	<td><font size="+1" color="#666666" >Username</font></td>
    	<td><input type="text" name="txtuname" autocomplete="off" placeholder="Username" style="width:200px"/></td>
 		</tr>
		<tr>
    	<td><font size="+1" color="#666666" >Password</font></td>
    	<td><input type="password" name="txtpwd" placeholder="Password" autocomplete="off" style="width:200px"/></td>
  		</tr>
		
  		<tr>
   		<td colspan="2" align="center"><input type="submit" name="btnlogin" value="LOGIN" />
		<a href="index.php?page=forgot_password.php">Forgot Password</a></td>
  		</tr>
		</table>
  </fieldset>
</table>

</form>
</body>
</html>
