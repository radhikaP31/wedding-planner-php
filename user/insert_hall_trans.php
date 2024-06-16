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
		$_SESSION["hall"]="hall";
		
		$date=$_POST[date_dsd];
		$date1=date("Y-m-d",strtotime($date));
		$c->sql="select * from hall_transaction where hall_id=".$_REQUEST["drphall"]." and date='$date1'";
		$c->select_query($c->sql);
		$row=mysqli_fetch_array($c->res);
		$a=$row[3];
		$b=$_REQUEST["drphall"];
		//$m=$_REQUEST["txtdate"];
		if($a==$b)
		{
			echo "<script>alert('Sorry! Hall is not available on ".$date."');document.location='index.php?page=hall_detail.php'</script>";
		}
		else
		{
			$c->sql="insert into hall_transaction values('',".$_SESSION["regi_id"].",'".session_id()."',".$_REQUEST["drphall"].",STR_TO_DATE('$date','%d-%m-%Y'),".$_REQUEST["txtcharge"].")";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Your hall has been successfully booked!');document.location='index.php?page=hall_detail.php'</script>";
		}
?>
</body>
</html>
