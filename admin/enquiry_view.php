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
$c->sql="select * from enquiry";
$c->select_query($c->sql);
echo "<table border='1'>";
echo "<th>Name</th>";
echo "<th>Email Id</th>";
echo "<th>Phone No.</th>";
echo "<th>Enquiry</th>";
while($row=mysqli_fetch_array($c->res))
{
echo "<tr>";
echo "<td>".$row[1]."</td>";
echo "<td>".$row[2]."</td>";
echo "<td>".$row[3]."</td>";
echo "<td>".$row[4]."</td>";
echo "</tr>";
}
echo "</table>";
?>
</body>
</html>
