<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php
	session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	$c->sql="select * from login where user_name='".$_REQUEST["txtuname"]."' and password='".$_REQUEST["txtpwd"]."'";
	$c->select_query($c->sql);
	$row=mysqli_fetch_array($c->res);
	$no=mysqli_num_rows($c->res);
	if(mysqli_num_rows($c->res) > 0)
	{
		if($row[6]=="admin")
		{
			$_SESSION["regi_id"]=$row[1];
			$_SESSION["user_name"]=$_REQUEST["txtuname"];
			header("location:admin/index.php?page=home.php");
		}
		elseif($row[6]=="user")
		{
			$_SESSION["regi_id"]=$row[1];
			$_SESSION["user_name"]=$_REQUEST["txtuname"];
			header("location:user/index.php?page=home.php");
		}
		else
		{
			$_SESSION["regi_id"]=$row[1];
			$_SESSION["user_name"]=$_REQUEST["txtuname"];
	 		header("location:index.php?page=home.php");
		}
	}
	else
	{
	echo "<script>alert('Username OR password is invalid!');document.location='index.php?page=login.php';</script>";
	}
?>
</body>
</html>
