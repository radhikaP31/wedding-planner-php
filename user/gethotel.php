<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script language="javascript" type="text/javascript" src="dhtmlgoodies_calendar/dhtmlgoodies_calendar/dhtmlgoodies_calendar.js"></script>
<link type="text/css" rel="stylesheet" href="dhtmlgoodies_calendar/dhtmlgoodies_calendar/dhtmlgoodies_calendar.css" media="screen">
</LINK>
</head>

<body>
<?php
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	
	echo "<select name='drphotel' onchange='showhotel_detail(this.value)'>";
	echo "<option value='0'>--select--</option>";
	$a=$_GET["q"];
	$c->sql="select * from hotel_master where city_id=".$a."";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
			echo "<option value=".$row[0].">".$row[1]."</option>";
	}
	echo "</select>";		
?>
	
</body>
</html>
