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
$c->sql="select * from mehndi_master LIMIT $offset, $rowsPerPage";
$c->select_query($c->sql);
if(isset($_REQUEST["id"]))
{
$c->sql="delete from mehndi_master where mehndi_id=".$_REQUEST["id"]."";
$c->insert_update_delete($c->sql);
echo "<script>alert('Data Deleted Successfully!');document.location='index.php?page=mehndi_master.php'</script>";
}
echo "<table>";
echo "<th>Mehndi Id</th>";
echo "<th>Mehendi Type</th>";
echo "<th>Charge</th>";
echo "<th>Delete</th>";
echo "<th>Update</th>";
while($row=mysqli_fetch_array($c->res))
{
echo "<tr>";
echo "<td>".$row[0]."</td>";
echo "<td>".$row[1]."</td>";
echo "<td>".$row[2]."</td>";
echo "<td><a href='grid_mehndi_master.php?id=".$row[0]."'>Delete</td>";
echo "<td><a href='index.php?page=update_mehndi_master.php&id=".$row[0]."&type=".$row[1]."&charge=".$row[2]."'>Update</td>";
echo "</tr>";
}
echo "</table>";
$c->sql = "SELECT COUNT(*) AS numrows FROM  mehndi_master";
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
    	$nav .= " <a href='index.php?page=mehndi_master.php&pagec=$pagec'>$pagec</a> ";
    } 
}
if ($PageNum > 1)
{
      $pagec  = $PageNum - 1;
      $prev  = "<a href='index.php?page=mehndi_master.php&pagec=$pagec'>Prev</a> ";
      $first = "<a href='index.php?page=mehndi_master.php&pagec=1'>First</a> ";
}  
else
{
     $prev  = '&nbsp;'; // we're on page one, don't print previous link
     $first = '&nbsp;'; // nor the first page link
}
if ($PageNum < $maxPage)
{
    $pagec = $PageNum + 1;
    $next = " <a href='index.php?page=mehndi_master.php&pagec=$pagec'>Next</a> ";
    $last = " <a href='index.php?page=mehndi_master.php&pagec=$maxPage'>Last</a> ";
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
