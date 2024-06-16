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
	if(isset($_REQUEST["captcha"]))
	{
	if($_SESSION["captcha"]==$_REQUEST["captcha"])
	{
	$c->sql="insert into registration values('','".$_REQUEST["txtfname"]."','".$_REQUEST["txtlname"]."','".$_REQUEST["txtadd"]."',".$_REQUEST["drpcity"].",'".$_REQUEST["txtpincode"]."',".$_REQUEST["drpstate"].",'".$_REQUEST["txtphn"]."','".$_REQUEST["txtemailid"]."')";
	$c->insert_update_delete($c->sql);
	
	
	$c->sql="select max(regi_id) from registration";
	$c->select_query($c->sql);
	$row=mysqli_fetch_array($c->res); 
	
	/*$p=$_POST['txtpwd'];
	$p1=md5($p);
	$c->sql1="insert into login values('',".$row[0].",'".$_REQUEST["txtuname"]."','".$p1."',".$_REQUEST["drpsecurityque"].",'".$_REQUEST["txtanswer"]."','user')";*/
	//$c->sql1="insert into login values('',".$row[0].",'".$_REQUEST["txtuname"]."','".$_REQUEST["txtpwd"]."',".$_REQUEST["drpsecurityque"].",'".$_REQUEST["txtanswer"]."','user')";
	$c->sql1="insert into login values('',".$row[0].",'".$_REQUEST["txtuname"]."','".$_REQUEST["txtpwd"]."',".$_REQUEST["drpsecurityque"].",'".$_REQUEST["txtanswer"]."','user')";
	$c->insert_update_delete($c->sql1);
	
	echo "<script>alert('Your registration done Successfully!');
					document.location='index.php?page=login.php'</script>";
	}
	else
	{
	echo "<script>alert('Invalid Code');document.location='index.php?page=registration.php'</script>";
	}
	}
	
	
?>
</body>
</html>
