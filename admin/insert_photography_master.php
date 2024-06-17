<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Photography Master</title>
</head>

<body>
<?php
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	$c->sql="insert into photography_master values('','".$_REQUEST["txtphtgname"]."',".$_REQUEST["txtcharge"].")";
	$c->insert_update_delete($c->sql);
	echo "<script>alert('Data Inserted Successfully!');
					document.location='index.php?page=photography_master.php'</script>";
?>
</body>
</html>
