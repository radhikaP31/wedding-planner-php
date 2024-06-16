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
		$_SESSION["hotel"]="hotel";
		
		$date=$_POST[date_dsd];
		$date1=date("Y-m-d",strtotime($date));
	
		$c->sql="select sum(rooms) as rm from hotel_transaction where hotel_id=".$_REQUEST["drphotel"]." and checkin_date='$date1'";
		$c->select_query($c->sql);
		$row=mysqli_fetch_array($c->res);
		$a=$row["rm"];
		//echo $a;
		$c->sql="select * from hotel_master where hotel_id=".$_REQUEST["drphotel"]."";
		$c->select_query($c->sql);
		$row1=mysqli_fetch_array($c->res);
		$b=$row1[3];
		//echo $b;
		$f=$b-$a;
		//echo $f;
		$g=$_REQUEST["txtroom"];
		//echo $g;
		//$m=$_REQUEST["date_dsd"];
		
		if($f<$g)
		{
			echo "<script>alert('Sorry! ".$g." Rooms are not available on ".$date." Only ".$f." rooms are available');document.location='index.php?page=hotel_detail.php'</script>";
		}
		else
		{
			$r=$_REQUEST["txtroom"]*$_REQUEST["txtcharge"];
			$c->sql="insert into hotel_transaction values('',".$_SESSION["regi_id"].",'".session_id()."',".$_REQUEST["drphotel"].",STR_TO_DATE('$date','%d-%m-%Y'),".$_REQUEST["txtroom"].",".$r.")";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Your hotel has been successfully booked!');document.location='index.php?page=hotel_detail.php'</script>";
		}
?>
</body>
</html>
