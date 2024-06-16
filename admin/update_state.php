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
</head>

<body>
<?php
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	if(isset($_REQUEST["btnupdate"]))
	{
		$c->sql="update state set state_name='".$_REQUEST["txtstate"]."' where state_id=".$_REQUEST["txtstateid"]."";
		$c->insert_update_delete($c->sql);
		echo "<script>alert('Data updated successfully!');document.location='index.php?page=state.php'</script>";
	}
	
	$c->sql="select * from state where state_id=".$_REQUEST["id"]."";
	$c->select_query($c->sql);
	$row=mysqli_fetch_array($c->res);
	
	
	
	
?>
<?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmupdatestate" action="" method="post" id="updatestate">
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>STATE DETAIL</b></legend>
	<table>
  <tr>
    <td>State Id</td>
    <td><input type="text" name="txtstateid" value="<?php echo $row[0];//$_REQUEST["id"];// ?>" readonly="true"/></td>
  </tr>
  <tr>
    <td>State Name</td>
    <td><input type="text" name="txtstate" value="<?php  echo $row[1];//$_REQUEST["statename"];// ?>" /></td>
	</tr>
  <tr>
    
    <td colspan="2" align="center"><input type="submit" name="btnupdate" value="Update" /></td>
  </tr>
  </table>
  </fieldset>
</table>
</form>
</body>
</html>
