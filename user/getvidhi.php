<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	$a=$_GET["q"];
	$c->sql="select * from vidhi_master where vidhi_id=".$_REQUEST["q"]."";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<img class='effectfront' src=../image/".$row[3]." height='150' width='150' />";
		echo "<input type='text' name='charge' value='".$row[2]."' readonly='true'/>";
	}
	?>	
	
	
</body>
</html>
