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
	
	$path="../image/".$_FILES["fimg"]["name"];
	if(move_uploaded_file($_FILES["fimg"]["tmp_name"],$path))
	{
		$c->sql="insert into hall_master values('','".$_REQUEST["txthallname"]."','".$_REQUEST["txtaddress"]."',".$_REQUEST["txtrooms"].",".$_REQUEST["txtcapacity"].",'".$_REQUEST["drpac"]."',".$_REQUEST["txtcharge"].",'".$_FILES["fimg"]["name"]."',".$_REQUEST["drpcity"].",".$_REQUEST["drpstate"].")";
		$c->insert_update_delete($c->sql);
		echo "<script>alert('Data inserted  successfully!');                                    			              document.location='index.php?page=hall_master.php'</script>";
	}
	else
	{
		echo "<script>alert('Please select image!');document.location='index.php?page=hall_master.php'</script>";
	}
	
?>

</body>
</html>
