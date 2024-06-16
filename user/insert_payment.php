	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php
	session_start();
	include("connection.php");
	$c=new connection();
	$c->connect();
	$a=$_POST[total];
	/*if($a==0)
	{
		echo "<script>alert('Please select plan!');document.location='../user/index.php?page=plandetail.php'</script>";
	}
	else
	{*/
		$c->sql="insert into payment values('',".$_SESSION["regi_id"].",'".session_id()."',".$_REQUEST["f"].",".$_REQUEST["v"].",".$_REQUEST["h"].",".$_REQUEST["hl"].",".$_REQUEST["m"].",".$_REQUEST["p"].",".$_REQUEST["s"].",'".date("Y/m/d")."',".$_REQUEST["total"].")";
		$c->insert_update_delete($c->sql);
		echo "<script>document.location='paypal.php?total=".$_REQUEST["total"]."'</script>";
	
?>
</body>
</html>
