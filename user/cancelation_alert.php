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
	$c->sql="select * from login where regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row=mysqli_fetch_array($c->res);
	$u1=$row[2];
	$u2=$_POST['txtuname'];
	
	$c->sql="select payment_id from payment where payment_id=".$_REQUEST["txtpaymentno"]." and regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row1=mysqli_fetch_array($c->res);
	$p1=$row1[0];
	$p2=$_POST['txtpaymentno'];
	
	if($p1==$p2)
	{
		if($u1==$u2)
		{
			$c->sql="delete from payment where payment_id=".$_REQUEST["txtpaymentno"]." and regi_id=".$_SESSION["regi_id"]."";
			$c->select_query($c->sql);
			if($c->res)
			{
			echo "<script>alert('Your cancellation done successfully!');document.location='index.php?page=index_my_booking.php'</script>";
			}
		}
		else
		{
				echo "<script>alert('Your cancellation can not done successfully! Please enter correct information');document.location='index.php?page=index_my_booking.php'</script>";
		}	
	}
	else
	{
				echo "<script>alert('Your cancellation can not done successfully! Please enter correct information');document.location='index.php?page=index_my_booking.php'</script>";
	}
	
	
?>
</body>
</html>
