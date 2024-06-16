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
	
	$c->sql="select * from food_master where food_name='".$_REQUEST["txtfoodname"]."'";
	$c->select_query($c->sql);
	$no=mysqli_fetch_array($c->res);
	if($no>0)
	{
		echo "<script>
				alert('Data already exists!');
				document.location='index.php?page=food_master.php';
			  </script>";
	}
	else
	{
		
			$c->sql="insert into food_master values('','".$_REQUEST["txtfoodname"]."')";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data inserted successfully!');document.location='index.php?page=food_master.php'</script>";
	
	}	
?>
</body>
</html>
