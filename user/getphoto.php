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
	$c->sql="select * from photography_master where photography_id=".$_REQUEST["q"]."";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<input type='text' name='txtcharge' value='".$row[2]."' readonly='true' style='width:155px'/>";
		echo "<a href='index.php?page=gallery.php&id=".$row[0]."'>Gallery</a>";
	}
		
?>	
<?php
		
		/*$c->sql="select * from photo where photography_id=".$_REQUEST["q"]."";
		$c->select_query($c->sql);
		while($row=mysqli_fetch_array($c->res))
		{
			echo "<img src=../image/".$row[2]." height='100' width='100' />";	
		}*/

//echo "<a href='gallery.php?id=".$a."'>Gallery</a>";
?>
</body>
</html>
