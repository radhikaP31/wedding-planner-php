<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script src="../validation/js/jquery-latest.js"></script>
<script src="../validation/js/jquery.validate.min.js"></script>
<script  src="../validation/js/script.js"></script>
<link href="../validation/css/bootstrap.css" rel="stylesheet"> 
<link href="../css/style.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php
//ob_start();
session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	
	if(isset($_REQUEST["btnsave"]))
	{
		$c->sql="select * from login where user_name='".$_SESSION["user_name"]."' and password='".$_REQUEST["txtopwd"]."'";
		$c->select_query($c->sql);
		$no=mysqli_num_rows($c->res);
		
		if($no>0)
		{
			$c->sql="update login set password='".$_REQUEST["txtnpwd"]."' where user_name='".$_SESSION["user_name"]."'";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('You have successfully changed your password');document.location='../admin/index.php?page=home.php';</script>";
		}
		else
		{
			echo "<script>alert('Invalid password');document.location='../admin/index.php?page=change_pwd_admin.php';</script>";
		}
		
	}
	$c->sql="select * from login where user_name='".$_SESSION["user_name"]."'";
	$c->select_query($c->sql); 
	$row=mysqli_fetch_array($c->res);	
?>
<?php
ob_start();
//session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmchangepwdadmin" method="post" id="changepwd">
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>CHANGE PASSWORD</b></legend>
	<table> 
 	<tr>
    <td>User Name</td>
    <td><input type="text" name="txtuname" readonly="true" value="<?php echo $row[2];?>" /> </td>
  </tr>
  <tr>
    <td>Old Password</td>
    <td><input type="password" name="txtopwd" placeholder="Old Password" autocomplete="off"/></td>
  </tr>
  <tr>
    <td>New Password</td>
    <td><input type="password" name="txtnpwd" placeholder="New Password" autocomplete="off"/></td>
  </tr>
  <tr>
    
    <td colspan="2" align="center"><input type="submit" name="btnsave" value="SAVE"/></td>
  </tr>
  </table>
  </fieldset>
</table>

</form>
</body>
</html>
