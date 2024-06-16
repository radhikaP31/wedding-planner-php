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
	$c->sql="insert into service_master values('','".$_REQUEST["txtservice"]."','".$_REQUEST["txtdes"]."',".$_REQUEST["txtcharge"].")";
	$c->insert_update_delete($c->sql);
	echo "<script>alert('Data Inserted Successfully!');
					document.location='index.php?page=service_master.php'</script>";
?>
</body>
</html>