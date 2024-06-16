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
			$c->sql="update hotel_master set hotel_name='".$_REQUEST["txthotelname"]."',hotel_address='".$_REQUEST["txthoteladd"]."',rooms=".$_REQUEST["txtrooms"].",charge=".$_REQUEST["txtcharge"].",image='".$_FILES["fimg"]["name"]."',city_id=".$_REQUEST["drpcity"].",state_id=".$_REQUEST["drpstate"]." where hotel_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data updated successfully!');document.location='index.php?page=hotel_master.php'</script>";
		}
	}
	$c->sql="select * from hotel_master where hotel_id=".$_REQUEST["id"]."";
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
<form name="frmupdatehotelmaster" action="" method="post" enctype="multipart/form-data" id="updatehotel">

<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><b>HOTEL DETAIL</b></legend>
	<table> 
  <tr>
    <td>Hotel Id </td>
    <td><input type="text" name="txthotelid" value="<?php echo $_REQUEST["id"]; ?>" readonly="true"/></td>
  </tr>
  <tr>
    <td>Hotel Name </td>
    <td><input type="text" name="txthotelname" value="<?php echo $_REQUEST["hotelname"]; ?>" /></td>
  </tr>	
  <tr>
    <td>Hotel Address</td>
    <td><input type="text" name="txthoteladd" value="<?php echo $_REQUEST["hoteladd"]; ?>" /></td>
  </tr>
 	<tr>
    <td>No Of rooms</td>
    <td><input type="text" name="txtrooms" value="<?php echo $_REQUEST["rooms"]; ?>" /></td>
  </tr>
  
  <tr>
    <td>Charges</td>
    <td><input type="text" name="txtcharge" value="<?php echo $_REQUEST["charge"]; ?>" /></td>
  </tr>
   <tr>
    <td>Hotel Image </td>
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
