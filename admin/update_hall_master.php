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
			$c->sql="update hall_master set hall_name='".$_REQUEST["txthallname"]."',hall_address='".$_REQUEST["txthalladd"]."',rooms=".$_REQUEST["txtrooms"].",capacity=".$_REQUEST["txtcapacity"].",type='".$_REQUEST["drpac"]."',charge=".$_REQUEST["txtcharge"].",image='".$_FILES["fimg"]["name"]."',city_id=".$_REQUEST["drpcity"].",state_id=".$_REQUEST["drpstate"]." where hall_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data updated successfully!');document.location='index.php?page=hall_master.php'</script>";
		}
	}
	$c->sql="select * from hall_master where hall_id=".$_REQUEST["id"]."";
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
<form name="frmupdatehalllmaster" action="" method="post" enctype="multipart/form-data" id="updatehall">
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>HALL DETAIL</b></legend>
	<table>
  <tr>
    <td>Hall Id </td>
    <td><input type="text" name="txthallid" value="<?php echo $_REQUEST["id"]; ?>" readonly="true"/></td>
  </tr>
  <tr>
    <td>Hall Name </td>
    <td><input type="text" name="txthallname" value="<?php echo $_REQUEST["hname"]; ?>" /></td>
  </tr>	
  <tr>
    <td>Hall Address</td>
    <td><input type="text" name="txthalladd" value="<?php echo $_REQUEST["halladd"]; ?>" /></td>
  </tr>
 	<tr>
    <td>No Of rooms</td>
    <td><input type="text" name="txtrooms" value="<?php echo $_REQUEST["rooms"]; ?>" /></td>
  </tr>
  <tr>
    <td>Capacity</td>
    <td><input type="text" name="txtcapacity"  value="<?php echo $_REQUEST["capacity"]; ?>"/></td>
  </tr>
  
  <tr>
    <td>A/C - Non A/C</td>
    <td>
		<select name="drpac">
			<option value="0">--select--</option>
			<?php
				$c->sql="select DISTINCT type from hall_master";
				$c->select_query($c->sql);
				while($row=mysql_fetch_assoc($c->res))
				{
					if($row["hall_id"]==$_REQUEST["type"])
					{
						echo "<option value=".$row['type']." selected='selected'>".$row['type']."</option>";
					}
					else
					{
						echo "<option value=".$row['type'].">".$row['type']."</option>";
					}
				}
			?>
		</select></td>
  </tr>
  <tr>
    <td>Charges</td>
    <td><input type="text" name="txtcharge" value="<?php echo $_REQUEST["charge"]; ?>" /></td>
  </tr>
   <tr>
    <td>Hall Image </td>
    <td><input type="file" name="fimg" /></td>
  </tr>
  <tr>
    <td>State Name </td>
    <td><select name="drpstate" onchange="showcity(this.value)">
			<option value="0">--select--</option>
			<?php
				include_once("connection.php");
				$c=new connection();
				$c->connect();
				$c->sql="select * from state";
				$c->select_query($c->sql);
				while($row=mysqli_fetch_array($c->res))
				{
					if($row[0]==$_REQUEST["state"])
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
    <td>City&nbsp;Name</td>
    <td><select id="drpcity" name="drpcity">
			
		</select></td>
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
