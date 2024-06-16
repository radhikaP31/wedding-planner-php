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
$c->sql="select * from state where state_name='".$_REQUEST["txtsname"]."'";
$c->select_query($c->sql);
$no=mysqli_fetch_array($c->res);
if($no>0)
{
echo "<script>alert('Data already exist!');document.location='index.php?page=state.php'</script>";
}
else
{
$c->sql="insert into state values('','".$_REQUEST["txtsname"]."')";
$c->insert_update_delete($c->sql);
echo "<script>alert('Data Inserted Sucessfully!'); document.location='index.php?page=state.php'</script>";

}
?>
</body>
</html>
