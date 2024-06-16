<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php 
	session_start();
	/*include("connection.php");
	$c=new connection();
	$c->connect();
	$c->sql="update food_transaction set sess_id='Null' where sess_id='".session_id()."'";
	$c->insert_update_delete($c->sql);
session_start();*/
session_destroy();

header("location:index.php?page=home.php");


?>
</body>
</html>
