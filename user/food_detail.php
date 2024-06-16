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
function showsubfood(str)
{
		
		if (str=="")
		{
  			document.getElementById("drpsub").innerHTML="";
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
    			document.getElementById("drpsub").innerHTML=xmlhttp.responseText;
    		}
  		}
  xmlhttp.open("GET","getsubfood.php?q="+str,true);
  xmlhttp.send();
}
function showsubfood_detail(str)
{
		if (str=="")
		{
  			document.getElementById("drpsubfooddetail").innerHTML="";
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
    			document.getElementById("drpsubfooddetail").innerHTML=xmlhttp.responseText;
    		}
  		}
  xmlhttp.open("GET","getsubfood_detail.php?r="+str,true);
  xmlhttp.send();
}
</script>
</head>

<body>
<?php
 error_reporting(E_ALL ^ E_NOTICE);
ob_start();
session_start();
// error_reporting(E_ALL ^ E_NOTICE);
//ob_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>

<form name="frmfooddetail" action="insert_food_trans.php" method="post" id="food_detail">
<table width="600" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><font size="+1" color="#B9005C">CATERING DETAIL</font></legend>
	<table> 
  <tr>
    <td><font size="+1" color="#666666" >Food&nbsp;Category</font></td>
    <td><select name="drpfoodname" required="" onchange="showsubfood(this.value)" style="width:400px">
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
		</select></td>
  </tr>
  <!--<tr>
	<td>Enter&nbsp;no.of&nbsp;persons</td>
	<td><input type="text" name="txtperson" /></td>
</tr>-->
  <tr>
    <td><font size="+1" color="#666666" >Food&nbsp;Name</font></td>
    <td><select name="drpsub" id="drpsub" required="" onchange="showsubfood_detail(this.value)" style="width:400px">
							</select></td>
  </tr>
   <tr>
  	<td><font size="+1" color="#666666" >Package Detail&nbsp;&nbsp;</font><br/><br /><br /><br /><br/><br /><br /><br /><br /><font size="+1" color="#666666" >Image</font><br/><br/><br/><br/><br/><br /><br /><font size="+1" color="#666666" ><br/><br/>Price(Rs.)</font></td>
  	<td><div id="drpsubfooddetail"></div></td>
  </tr>
  <tr>
	<td><font size="+1" color="#666666" >Enter no.of persons</font></td>
	<td><input type="text" name="txtperson" required="" style="width:400px"/></td>
	</tr>
	<tr>
	<td><font size="+1" color="#666666" >Date</font></td>
	<td>
	<input type="text" id="date-sa" name="date_dsd" required="" style="width:400px" readonly/>
	</td>
    <link href="../css/jquery.ui.datepicker.css" rel="stylesheet">
   	<link href="../css/jquery.ui.theme.css" rel="stylesheet">
	<script src="../js1/jquery-latest.js"></script>
	<script type="text/javascript" src="../js1/datepicker.min.js"></script>
    <script src="../js1/jquery-ui.js"></script>
	<script>
		var $j = jQuery.noConflict()
    	var dateToday = new Date();
        $j(function() {
        $j( "#date-sa" ).datepicker({
        changeMonth: true,
        changeYear: true,
        yearRange: '1950:2020',
        showOn: "button",
        buttonImage: "../css/images/calendar.gif",
        buttonImageOnly: true,
        dateFormat: "dd-mm-yy",
		minDate: dateToday
        });
                        
        });
                    
    </script>
	</tr>
	
  <tr>
	<td colspan="4" align="center"><input type="submit" name="btnsubmit" value="SUBMIT" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="index.php?page=plandetail.php">Back</a></td>
	</tr>
  </table>
  </fieldset>
</table>

</form>
</body>
</html>
