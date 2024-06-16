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
	$rowsPerPage=5;
	$PageNum=1;
	if(isset($_REQUEST["pagec"]))
	{
 		$PageNum = $_REQUEST["pagec"];
	}
	$offset = ($PageNum - 1) * $rowsPerPage;
	$c->sql="select * from hall_master h,city c,state s where h.city_id=c.city_id and h.state_id=s.state_id LIMIT $offset, $rowsPerPage";
	$c->select_query($c->sql);
	if(isset($_REQUEST["id"]))
	{
		$c->sql="delete from hall_master where hall_id=".$_REQUEST["id"]."";
		$c->insert_update_delete($c->sql);
		echo "<script>alert('Data Deleted Successfully!');document.location='index.php?page=hall_master.php'</script>";
	}
	echo "<table>";
	echo "<th>Hall Id</th>";
	echo "<th>Hall Name</th>";
	echo "<th>Hall Address</th>";
	echo "<th>No of rooms</th>";
	echo "<th>Capacity</th>";
	echo "<th>Type</th>";
	echo "<th>Charges</th>";
	echo "<th>Image</th>";
	echo "<th>City</th>";
	echo "<th>State</th>";
	echo "<th>&nbsp;Delete</th>";
	echo "<th>&nbsp;&nbsp;&nbsp;&nbsp;Update</th>";
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		echo "<td>".$row[0]."</td>";
		echo "<td>".$row[1]."</td>";
		echo "<td>".$row[2]."</td>";
		echo "<td>".$row[3]."</td>";
		echo "<td>".$row[4]."</td>";
		echo "<td>".$row[5]."</td>";
		echo "<td>".$row[6]."</td>";
		echo "<td><img class='effectfront' src=../image/".$row[7]." height='100' width='100' /></td>";
		echo "<td>".$row[12]."</td>";
		echo "<td>".$row[14]."</td>";
		echo "<td>&nbsp;<a href='grid_hall_master.php?id=".$row[0]."'>Delete</a></td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;<a href='index.php?page=update_hall_master.php&id=".$row[0]."&hname=".$row[1]."&halladd=".$row[2]."&rooms=".$row[3]."&capacity=".$row[4]."&type=".$row[5]."&charge=".$row[6]."&image=".$row[7]."&city=".$row[8]."&state=".$row[9]."'>Update</td>";
		echo "</tr>";
	}
	echo "</table>";
$c->sql = "SELECT COUNT(*) AS numrows FROM  hall_master";
$c->select_query($c->sql);
$row = mysqli_fetch_array($c->res);
$numrows = $row['numrows'];
$maxPage = ceil($numrows/$rowsPerPage);

$nav  = '';
for($pagec = 1; $pagec <= $maxPage; $pagec++)
{
	if ($pagec == $PageNum)
    {
    	$nav .= " $pagec "; // no need to create a link to current page
    }
    else
    {
    	$nav .= " <a href='index.php?page=hall_master.php&pagec=$pagec'>$pagec</a> ";
    } 
}
if ($PageNum > 1)
{
      $pagec  = $PageNum - 1;
      $prev  = "<a href='index.php?page=hall_master.php&pagec=$pagec'>Prev</a> ";
      $first = "<a href='index.php?page=hall_master.php&pagec=1'>First</a> ";
}  
else
{
     $prev  = '&nbsp;'; // we're on page one, don't print previous link
     $first = '&nbsp;'; // nor the first page link
}
if ($PageNum < $maxPage)
{
    $pagec = $PageNum + 1;
    $next = " <a href='index.php?page=hall_master.php&pagec=$pagec'>Next</a> ";
    $last = " <a href='index.php?page=hall_master.php&pagec=$maxPage'>Last</a> ";
} 
else
{
   $next = '&nbsp;'; // we're on the last page, don't print next link
   $last = '&nbsp;'; // nor the last page link
}
echo "<tr></tr>";
echo "<tr><td colspan='5' align='center' >";
echo $first . $prev . $nav . $next . $last;
echo "</td></tr>";
?>
</body>
</html>
