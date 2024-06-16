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
<form name="frmcity" method="post" action="insert_city.php" id="city">
<table width="450" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend>CITY DETAIL</legend>
	<table> 
  <tr>
    <td>State Name</td>
    <td><select name="drpstate">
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
		</select>
	</td>
  </tr>
  <tr>
    <td>City Name</td>
    <td><input type="text" name="txtcname" placeholder="City Name" autocomplete="off"/></td>
  </tr>
  <tr>
  	<td></td>
    <td><input type="submit" name="btnsave" value="SAVE" /></td>
  </tr>
  <tr>
  	<td colspan="2" align="center"><?php include('grid_city.php');?></td>
  </tr>
  </table>
  </fieldset>
</table>
</form>

</body>
</html>
