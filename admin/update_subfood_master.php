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
			$path="../image/".$_FILES["fimg"]["name"];
			if(move_uploaded_file($_FILES["fimg"]["tmp_name"],$path))
			{
				$c->sql="update subfood_master set food_id='".$_REQUEST["drpfood"]."',subfood_name='".$_REQUEST["txtsfoodname"]."',description='".$_REQUEST["tades"]."',price=".$_REQUEST["txtsfoodprice"].",image='".$_FILES["fimg"]["name"]."' where subfood_id=".$_REQUEST["id"]."";
				$c->insert_update_delete($c->sql);
				echo "<script>alert('Data updated successfully!');document.location='index.php?page=subfood_master.php'</script>";
			}
	}
	$c->sql="select * from subfood_master where subfood_id=".$_REQUEST["id"]."";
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
<form name="frmupdatesubfoodmaster" action="" method="post" enctype="multipart/form-data" id="updatesubfood">
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>SUBFOOD DETAIL</b></legend>
	<table> 
  <tr>
    <td>Food Id</td>
    <td><input type="text" name="txtsubfoodid" value="<?php echo $_REQUEST["id"]; ?>" readonly="true"/></td>
  </tr>
  <tr>
    <td>Food Category</td>
    <td><select name="drpfood">
			<option value="0">--select--</option>
			<?php
				$c->sql="select * from food_master";
				$c->select_query($c->sql);
				while($row=mysqli_fetch_array($c->res))
				{
					if($row[0]==$_REQUEST["fname"])
					{
						echo "<option value=".$row[0]." selected='selected'>".$row[1]."</option>";
					}
					else
					{
						echo "<option value=".$row[0].">".$row[1]."</option>";
					}
				}
			?>
		</select>
		</td>
  </tr>
   <tr>
    <td>Subfood Name</td>
    <td><input type="text" name="txtsfoodname" value="<?php echo $_REQUEST["sfname"]; ?>" /></td>
  </tr>

  <tr>
  <td>Description</td>
    <td><textarea cols="15" rows="10" name="tades"><?php echo $_REQUEST["v"];?></textarea></td>
    
  </tr>
  <tr>
    <td>Price</td>
    <td><input type="text" name="txtsfoodprice" value="<?php echo $_REQUEST["price"]; ?>" /></td>
  </tr>
  <tr>
    <td>Image</td>
    <td><input type="file" name="fimg" /></td>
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
