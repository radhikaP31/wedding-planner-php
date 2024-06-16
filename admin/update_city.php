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
		$c->sql="update city set state_id=".$_REQUEST["drpstate"].",city_name='".$_REQUEST["txtcityname"]."' where city_id=".$_REQUEST["id"]."";
		$c->insert_update_delete($c->sql);
		echo "<script>alert('Data updated successfully!');document.location='index.php?page=city.php'</script>";
	}
	
	//$c->sql="select * from newcity where  city_id=".$_REQUEST["id"]."";
	//$c->select_query($c->sql);
	//$row=mysqli_fetch_array($c->res);
	
	
	
	
?>
<?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmupdatecity" action="" method="post" id="updatecity">
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>CITY DETAIL</b></legend>
	<table> 
  <tr>
    <td>City Id</td>
    <td><input type="text" name="txtcityid" value="<?php echo $_REQUEST["id"];//$row[0];  ?>" readonly="true"/></td>
  </tr>
  <tr>
    <td>State Name</td>
    <td>
		<select name="drpstate">
			<option value="0">--select--</option>
			<?php
				$c->sql="select * from state";
				$c->select_query($c->sql);
				while($row=mysqli_fetch_array($c->res))
				{
					if($row[0]==$_REQUEST["sname"])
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
    <td>City Name</td>
    <td><input type="text" name="txtcityname" value="<?php echo $_REQUEST["cname"];//$row[2]; ?>" /></td>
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
