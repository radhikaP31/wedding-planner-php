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
	$c->sql="select * from service_master where service_id=".$_REQUEST["q"]."";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<textarea cols='15' rows='4' name='tades'>".$row[2]."</textarea>";
		echo "<input type='text' name='txtcharge' value='".$row[3]."' readonly='true' style='width:155px'/>";
		echo "<a href='index.php?page=gallery_service.php&id=".$row[0]."'>Gallery</a>";
	}
		
?>	
</body>
</html>
