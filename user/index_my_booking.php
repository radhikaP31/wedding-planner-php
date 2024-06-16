<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" />
<script src="../js1/jquery-1.9.1.js"></script>
<script src="../js1/jquery-ui-1.10.2.custom.js"></script>
<link rel="stylesheet" href="/resources/demos/style.css" />
<link href="../css/style.css" rel="stylesheet">
<script>
var $j = jQuery.noConflict()
$j(function() {
$j( "#tabs" ).tabs();
});
</script>
</head>

<body>
<?php
error_reporting(E_ALL ^ E_NOTICE);
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<div id="tabs">
<ul>

<li><a href="#tabs-1">My Booking</a></li>
<li><a href="#tabs-2">Edit Profile</a></li>
<li><a href="#tabs-3">Change Password</a></li>
<li><a href="#tabs-4">Cancellation</a></li>
</ul>
<div id="tabs-1">
<?php
    ob_start();
	session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	//$c->sql="select * from payment where regi_id=".$_SESSION["regi_id"]."";
	$c->sql="select * from payment p,food_transaction ft,subfood_master sfm,vidhi_transaction vt,vidhi_master vm,hotel_transaction ht,hotel_master hm,hall_transaction hlt,hall_master hlm,mehndi_transaction mt,mehndi_master mm,photography_transaction pt,photography_master pm,service_transaction st,service_master sm where p.foodtrans_id=ft.foodtrans_id and ft.subfood_id=sfm.subfood_id and p.vidhitrans_id=vt.vidhitrans_id and vt.vidhi_id=vm.vidhi_id and p.hoteltrans_id=ht.hoteltrans_id and ht.hotel_id=hm.hotel_id and p.halltrans_id=hlt.halltrans_id and hlt.hall_id=hlm.hall_id and p.mehnditrans_id=mt.mehnditrans_id and mt.mehndi_id=mm.mehndi_id and p.photographytrans_id=pt.photographytrans_id and pt.photography_id=pm.photography_id and p.servicetrans_id=st.servicetrans_id and st.service_id=sm.service_id and p.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	echo "<table align='center' border='1'>";
	echo "<th>Payment No.</th>";
	
	echo "<th>Food Name</th>";
	echo "<th>Vidhi Name</td>";
	echo "<th>Hotel Name</th>";
	echo "<th>Hall Name</td>";
	echo "<th>Mehndi Type</th>";
	echo "<th>Photographer Name</td>";
	echo "<th>Service Name</td>";
	echo "<th>Date</th>";
	echo "<th>Total Amount</th>";
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		echo "<td>".$row[0]."</td>";
		echo "<td>".$row[21]."</td>";
		echo "<td>".$row[33]."</td>";
		echo "<td>".$row[44]."</td>";
		echo "<td>".$row[58]."</td>";
		echo "<td>".$row[75]."</td>";
		echo "<td>".$row[84]."</td>";
		echo "<td>".$row[93]."</td>";
		echo "<td>".$row[10]."</td>";
		echo "<td>".$row[11]."</td>";
		echo "</tr>";
		
	}
	echo "</table>";
?>
</div>
<div id="tabs-2">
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
  xmlhttp.open("GET","getcity.php?q="+str,true);
  xmlhttp.send();
}
	

</script>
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
		
		echo "<script>alert('Data updated');document.location='index.php?page=index_my_booking.php';</script>";	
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
		<legend><font size="+1" color="#B9005C">EDIT PROFILE</font></legend>
		<table>
  <tr>
    <td>First&nbsp;Name</td>
    <td><input type="text" name="txtfname" value="<?php echo $row[1];?>" style="width:155px"/></td>
  </tr>
  <tr>
    <td>Last&nbsp;Name</td>
    <td><input type="text" name="txtlname" value="<?php echo $row[2];?>" style="width:155px"/></td>
  </tr>
  <tr>
    <td>Address</td>
    <td><textarea cols="14" rows="5" name="taddress" style="width:155px"><?php echo $row[3];?></textarea></td>
  </tr>
  <tr>
    <td>State&nbsp;Name</td>
    <td><select name="drpstate" onchange="showcity(this.value)" style="width:155px">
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
    <td><select name="drpcity" id="drpcity" style="width:155px">
			<option value="0">--select--</option>
			
		</select></td>
  </tr>
  <tr>
    <td>Pincode</td>
    <td><input type="text" name="txtpincode" value="<?php echo $row[5];?>" style="width:155px"/></td>
  </tr>
  
  <tr>
    <td>Phone&nbsp;No.</td>
    <td><input type="text" name="txtphn" value="<?php echo $row[7];?>" style="width:155px"/></td>
  </tr
  ><tr>
    <td>Email&nbsp;Id</td>
    <td><input type="text" name="txtemail" value="<?php echo $row[8];?>" style="width:155px"/></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btnupdate" value="Update" /></td>
  </tr>
   </table>
  </fieldset>
</table>
</form>
</div>
<div id="tabs-3">
<script src="../validation/js/jquery-latest.js"></script>
<script src="../validation/js/jquery.validate.min.js"></script>
<script  src="../validation/js/script.js"></script>
<link href="../validation/css/bootstrap.css" rel="stylesheet"> 
<?php
	session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	
	if(isset($_REQUEST["btnsave"]))
	{
		$c->sql="select * from login where user_name='".$_SESSION["user_name"]."' and password='".$_REQUEST["txtopwd"]."'";
		$c->select_query($c->sql);
		$no=mysqli_num_rows($c->res);
		
		if($no>0)
		{
			$c->sql="update login set password='".$_REQUEST["txtnpwd"]."' where user_name='".$_SESSION["user_name"]."'";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('You have successfully changed your password');document.location='../user/index.php?page=index_my_booking.php';</script>";
		}
		else
		{
			echo "<script>alert('Invalid password');document.location='../user/index.php?page=index_my_booking.php';</script>";
		}
		
	}
	$c->sql="select * from login where user_name='".$_SESSION["user_name"]."'";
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
<form name="frmchangepwduser" method="post" id="changepwd">
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><font size="+1" color="#B9005C">CHANGE PASSWORD</font></legend>
	<table> 
 	<tr>
    <td>User Name</td>
    <td><input type="text" name="txtuname" readonly="true" value="<?php echo $row[2];?>" style="width:155px"/> </td>
  </tr>
  <tr>
    <td>Old Password</td>
    <td><input type="password" name="txtopwd" placeholder="Old Password" autocomplete="off" style="width:155px"/></td>
  </tr>
  <tr>
    <td>New Password</td>
    <td><input type="password" name="txtnpwd" placeholder="New Password" autocomplete="off" style="width:155px"/></td>
  </tr>
  <tr>
    
    <td colspan="2" align="center"><input type="submit" name="btnsave" value="Save"/></td>
  </tr>
  </table>
  </fieldset>
</table>

</form>
</div>
<div id="tabs-4">
<script src="../validation/js/jquery-latest.js"></script>
<script src="../validation/js/jquery.validate.min.js"></script>
<script  src="../validation/js/script.js"></script>
<link href="../validation/css/bootstrap.css" rel="stylesheet"> 
<?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form method="post" action="cancelation_alert.php" id="cancelbooking">
<table align="center">
		<tr>
			<td>
			<fieldset>
			<legend><font size="+1" color="#B9005C">CANCELLATION</font></legend>
			<table>
				<tr>
					<td>
						Payment&nbsp;No.
					</td>
					<td>
						<input type="text" name="txtpaymentno" placeholder="Payment Number" autocomplete="off" style="width:155px"/>
					</td>
				</tr>
				<tr>
					<td>
						User&nbsp;Name
					</td>
					<td>
						<input type="text" name="txtuname" placeholder="User Name" autocomplete="off" style="width:155px"/>
					</td>
				</tr>
				<tr>
				<td colspan="2" align="center">
					<input type="submit" name="btncancelsubmit" value="Submit" />
				</td>
				</tr>
				</table>
			</fieldset>
			
	</table>
	</form>
</div>
</div>
</body>
</html>
