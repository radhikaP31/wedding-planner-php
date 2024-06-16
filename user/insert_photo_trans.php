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
	$_SESSION["photo"]="photo";
	$date=$_POST[date_dsd];
	$c->sql="insert into photography_transaction values('',".$_SESSION["regi_id"].",'".session_id()."',".$_REQUEST["drpphotoname"].",STR_TO_DATE('$date','%d-%m-%Y'),".$_REQUEST["txtcharge"].")";
	$c->insert_update_delete($c->sql);
	echo "<script>alert('Photographer has been successfully booked!');document.location='index.php?page=photography_detail.php'</script>";
?>
</body>
</html>
