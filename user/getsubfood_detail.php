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
	$a=$_GET["r"];
	$c->sql="select * from subfood_master where subfood_id=".$_REQUEST["r"]."";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<textarea name='tades' cols='15' rows='10' readonly='true' style='width:155px'>".$row[3]."</textarea>";
		echo "<br/><br/>";
		echo "<img class='effectfront' src=../image/".$row[5]." height='150' width='150' />";
		echo "<br/>";
		echo "<input type='text' name='txtcharge' value='".$row[4]."' readonly='true' id='c' style='width:155px'/>";
	}
?>

</body>
</html>
