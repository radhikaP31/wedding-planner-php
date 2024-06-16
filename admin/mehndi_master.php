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
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmmehndi" action="insert_mehndi_master.php" method="post" id="mehndi">
<table width="450" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><B>MEHNDI DETAIL</B></legend>
	<table>
  <tr>
    <td>Mehendi Type</td>
    <td><input type="text" name="txtmehnditype" placeholder="Mehndi Type" autocomplete="off" /></td>
  </tr>
  <tr>
    <td>Charges</td>
    <td><input type="text" name="txtcharge" placeholder="Mehndi Charge" autocomplete="off"/></td>
  </tr>
  <tr>
  	<td colspan="2" align="center"><input type="submit" name="btnsave" value="Save" /></td>
  </tr>
  <tr>
  <td colspan="2" align="center"><?php include('grid_mehndi_master.php');?></td>
  </tr>
  </table>
  </fieldset>
  </table>

</form>
</body>
</html>
