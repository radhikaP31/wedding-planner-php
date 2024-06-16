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
<form name="frmservice" action="insert_service_master.php" method="post" id="service">
<table width="450" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>SERVICE DETAIL</b></legend>
	<table>
  <tr>
    <td>Service Name</td>
    <td><input type="text" name="txtservice" placeholder="Service Name" autocomplete="off"/></td>
  </tr>
  <tr>
    <td>Description</td>
    <td><textarea cols="14" rows="5" name="txtdes" placeholder="Service Description" autocomplete="off"></textarea></td>
  </tr>
  <tr>
    <td>Service Charge</td>
    <td><input type="text" name="txtcharge" placeholder="Service Charge" autocomplete="off"/></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btnsave" value="Save" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><?php include('grid_service_master.php');?></td>
  </tr>
  </table>
  </fieldset>
</table>

</form>
</body>
</html>
