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
		$_SESSION["mehndi"]="mehndi";
		$a=$_REQUEST["txtcharge"]*$_REQUEST["txtperson"];
		$date=$_POST[date_dsd];
		$c->sql="insert into mehndi_transaction values('',".$_SESSION["regi_id"].",'".session_id()."',".$_REQUEST["drpmehndiname"].",".$_REQUEST["txtperson"].",".$a.",STR_TO_DATE('$date','%d-%m-%Y'))";
		$c->insert_update_delete($c->sql);
		echo "<script>alert('Your order has been successfully send!');document.location='index.php?page=mehndi_detail.php'</script>";
?>
</body>
</html>
