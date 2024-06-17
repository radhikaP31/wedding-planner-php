<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Security Question</title>
</head>

<body>
<?php
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	
	echo "<select name='drpsecurity'>";
	echo "<option value='0'>--select--</option>";
	$a=$_GET["q"];
	$c->sql="select * from login l,security s where l.security_id=s.security_id and user_name='".$a."'";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
			echo "<option value=".$row[0].">".$row[8]."</option>";
	}
	echo "</select>";		
?>
</body>
</html>
