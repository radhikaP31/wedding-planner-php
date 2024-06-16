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
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmhallmaster" action="insert_hall_master.php" method="post" enctype="multipart/form-data" id="hall">
<table width="500" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><B>HALL DETAIL</B></legend>
	<table> 
  <tr>
    <td>Hall&nbsp;Name</td>
    <td><input type="text" name="txthallname" placeholder="Hall Name" autocomplete="off"/></td>
  </tr>
  
  <tr>
    <td>Hall&nbsp;Address</td>
    <td><textarea name="txtaddress" rows="5" cols="10" placeholder="Hall Address" autocomplete="off"></textarea></td>
  </tr>
  
  <tr>
    <td>No.Of Rooms </td>
    <td><input type="text" name="txtrooms" placeholder="No. of rooms in hall " autocomplete="off"/></td>
  </tr>
  
  <tr>
    <td>Capacity</td>
    <td><input type="text" name="txtcapacity" placeholder="Capacity of hall" autocomplete="off"/></td>
  </tr>
  
  <tr>
    <td>A/C - Non A/C</td>
	<td><select name="drpac">
		<option value="0">--Select--</option>
		<option value="A/C">A/C</option>
		<option value="Non A/C">Non A/C</option>
	</select></td>
  </tr>
  
  <tr>
    <td>Charges</td>
    <td><input type="text" name="txtcharge"  placeholder="Hall Charges" autocomplete="off"/></td>
  </tr>
  
  <tr>
    <td>Hall Image</td>
    <td><input type="file" name="fimg" placeholder="Hall Image" autocomplete="off"/></td>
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
					echo "<option value=".$row[0].">".$row[1]."</option>";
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
  	<td></td>
  	<td><input type="submit" name="btnsave" value="Save" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><?php include('grid_hall_master.php');?></td>
  </tr>
  </table>
  </fieldset>
</table>


</form>

</body>
</html>
