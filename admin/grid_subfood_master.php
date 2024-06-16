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
	$rowsPerPage=3;
	$PageNum=1;
	if(isset($_REQUEST["pagec"]))
	{
 		$PageNum = $_REQUEST["pagec"];
	}
	$offset = ($PageNum - 1) * $rowsPerPage;
$c->sql="select * from subfood_master sf,food_master f where sf.food_id=f.food_id LIMIT $offset, $rowsPerPage";
$c->select_query($c->sql);
if(isset($_REQUEST["id"]))
{
$c->sql="delete from subfood_master where subfood_id=".$_REQUEST["id"]."";
$c->insert_update_delete($c->sql);
echo "<script>alert('Data Deleted Successfully!');document.location='index.php?page=subfood_master.php'</script>";
}
echo "<table border='1'>";
echo "<th>Food Id</th>";
echo "<th>&nbsp;&nbsp;Food Category</th>";
echo "<th>&nbsp;&nbsp;Food Name</th>";
echo "<th>&nbsp;&nbsp;Description</th>";
echo "<th>&nbsp;&nbsp;Price</th>";
echo "<th>&nbsp;&nbsp;Image</th>";
echo "<th>&nbsp;&nbsp;Delete</th>";
echo "<th>&nbsp;&nbsp;&nbsp;&nbsp;Update</th>";
while($row=mysqli_fetch_array($c->res))
{
echo "<tr>";
echo "<td>&nbsp;&nbsp;".$row[0]."</td>";
echo "<td>&nbsp;&nbsp;".$row[7]."</td>";
echo "<td>&nbsp;&nbsp;".$row[2]."</td>";
echo "<td>&nbsp;&nbsp;".$row[3]."</td>";
echo "<td>&nbsp;&nbsp;".$row[4]."</td>";
echo "<td>&nbsp;&nbsp;<img src=../image/".$row[5]." height='100' width='100' /></td>";
echo "<td>&nbsp;&nbsp;<a href='grid_subfood_master.php?id=".$row[0]."'>Delete</td>";
echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;<a href='index.php?page=update_subfood_master.php&id=".$row[0]."&fname=".$row[1]."&sfname=".$row[2]."&v=".$row[3]."&price=".$row[4]."&image=".$row[5]."'>Update</td>";
echo "</tr>";
}
echo "</table>";
$c->sql = "SELECT COUNT(*) AS numrows FROM  subfood_master";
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
    	$nav .= " <a href='index.php?page=subfood_master.php&pagec=$pagec'>$pagec</a> ";
    } 
}
if ($PageNum > 1)
{
      $pagec  = $PageNum - 1;
      $prev  = "<a href='index.php?page=subfood_master.php&pagec=$pagec'>Prev</a> ";
      $first = "<a href='index.php?page=subfood_master.php&pagec=1'>First</a> ";
}  
else
{
     $prev  = '&nbsp;'; // we're on page one, don't print previous link
     $first = '&nbsp;'; // nor the first page link
}
if ($PageNum < $maxPage)
{
    $pagec = $PageNum + 1;
    $next = " <a href='index.php?page=subfood_master.php&pagec=$pagec'>Next</a> ";
    $last = " <a href='index.php?page=subfood_master.php&pagec=$maxPage'>Last</a> ";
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
