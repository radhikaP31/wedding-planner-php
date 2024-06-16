<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script language="javascript" type="text/javascript" src="dhtmlgoodies_calendar/dhtmlgoodies_calendar/dhtmlgoodies_calendar.js"></script>
<link type="text/css" rel="stylesheet" href="dhtmlgoodies_calendar/dhtmlgoodies_calendar/dhtmlgoodies_calendar.css" media="screen">
</LINK>
<script src="../validation/js/jquery-latest.js"></script>
<script src="../validation/js/jquery.validate.min.js"></script>
<script  src="../validation/js/script.js"></script>
<link href="../validation/css/bootstrap.css" rel="stylesheet"> 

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
  xmlhttp.open("GET","getcityedit.php?q="+str,true);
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
<?php
	session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	if(isset($_REQUEST["btnupdate"]))
	{
		$c->sql="update  registration set first_name='".$_REQUEST["txtfname"]."',last_name='".$_REQUEST["txtlname"]."',address='".$_REQUEST["taddress"]."',city_id=".$_REQUEST["drpcity"].",pincode=".$_REQUEST["txtpincode"].",state_id=".$_REQUEST["drpstate"].",phone_no=".$_REQUEST["txtphn"].",email_id='".$_REQUEST["txtemail"]."' where regi_id='".$_SESSION["regi_id"]."'";
		$c->insert_update_delete($c->sql);
		
		echo "<script>alert('Data updated');document.location='index.php?page=edit_profile.php';</script>";	
	}
	$c->sql="select * from registration where regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row=mysqli_fetch_array($c->res);
?>
<form name="frmeditpro" method="post" id="editpro">

<table width="400" align="center">
    <tr>
		<td>
  		<fieldset>
		<legend>EDIT PROFILE</legend>
		<table>
  <tr>
    <td>First&nbsp;Name</td>
    <td><input type="text" name="txtfname" value="<?php echo $row[1];?>"/></td>
  </tr>
  <tr>
    <td>Last&nbsp;Name</td>
    <td><input type="text" name="txtlname" value="<?php echo $row[2];?>"/></td>
  </tr>
  <tr>
    <td>Address</td>
    <td><textarea cols="14" rows="5" name="taddress"><?php echo $row[3];?></textarea></td>
  </tr>
  <tr>
    <td>State&nbsp;Name</td>
    <td><select name="drpstate" onchange="showcity(this.value)">
			<option value="0">--select--</option>
			<?php
				$c->sql="select * from state";
				$c->select_query($c->sql);
				while($row1=mysqli_fetch_array($c->res))
				{
					if($row1[0]==$row[6])
					{
						echo "<option value=".$row1[0]." selected='selected'>".$row1[1]."</option>";
					}
					else
					{
						echo "<option value=".$row1[0].">".$row1[1]."</option>";
					}
				}
			?>
		</select></td>
  </tr>
  <tr>
    <td>City&nbsp;Name</td>
    <td><select name="drpcity" id="drpcity">
			<option value="0">--select--</option>
			
		</select></td>
  </tr>
  <tr>
    <td>Pincode</td>
    <td><input type="text" name="txtpincode" value="<?php echo $row[5];?>"/></td>
  </tr>
  
  <tr>
    <td>Phone&nbsp;No.</td>
    <td><input type="text" name="txtphn" value="<?php echo $row[7];?>"/></td>
  </tr
  ><tr>
    <td>Email&nbsp;Id</td>
    <td><input type="text" name="txtemail" value="<?php echo $row[8];?>"/></td>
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
