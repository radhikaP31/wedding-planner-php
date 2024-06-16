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
<form name="frmsubfoodmaster" action="insert_subfood_master.php" method="post" enctype="multipart/form-data" id="subfood">
<table width="650" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend>SUBFOOD DETAIL</legend>
	<table width="800"> 
  <tr>
    <td>Food Category</td>
    <td><select name="drpfoodname" style="width:900px;">
			<option value="0">--Select--</option>
			<?php
				include_once("connection.php");
				$c=new connection();
				$c->connect();
				$c->sql="select * from food_master";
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
    <td>Food Name</td>
    <td><input type="text" name="txtsfood" placeholder="Package Name" autocomplete="off"/></td>
  </tr>
  <tr>	
  	<td>Description</td>
	<td><textarea cols="15" rows="10" placeholder="Package Detail" autocomplete="off" name="tades"></textarea></td>
  </tr>
  <tr>
    <td>Price</td>
    <td><input type="text" name="txtprice" placeholder="Package Price" autocomplete="off"/></td>
  </tr>
  <tr>
    <td>Image</td>
    <td><input type="file" name="fimg" /></td>
  </tr>
  <tr>
    <td></td>
    <td><input type="submit" name="btnsave" value="Save" /></td>
  </tr>
   <tr>
    <td colspan="2" align="center"><?php include('grid_subfood_master.php');?></td>
  </tr>
  </table>
  </fieldset>
</table>

</form>
</body>
</html>
