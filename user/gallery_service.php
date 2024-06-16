<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="../css/slimbox2.css" type="text/css" media="screen" /> 
<script type="text/JavaScript" src="../js1/slimbox2.js"></script> 

<script type="text/JavaScript">
$(document).ready(function() {
	$('#gallery li').hover(
		function(){$('span',this).slideToggle('slow');},
		function(){$('span',this).slideToggle('slow');
     });
});
</script>

</head>

<body>
<?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<?php
		include_once("connection.php");
		$c=new connection();
		$c->connect();
		$c->sql="select * from service_image where service_id=".$_REQUEST["id"]."";
		$c->select_query($c->sql);
	?>
	<div id="templatemo_main">
	<a href="index.php?page=service_detail.php">Back</a><br /><br />
      			<ul id="gallery" class="nobullet">
                    <li>
	<?php
		//echo "<table align='center'>";
		//echo "<tr><td>";
		while($row=mysqli_fetch_array($c->res))
		{
			echo "<a href='../image/".$row[2]."' rel='lightbox[portfolio]'><img src=../image/".$row[2]." alt='Gallery Image 1' height='200' width='200'/></a>&nbsp;&nbsp;";
			//echo "&nbsp;&nbsp;<img class='effectfront' src=../image/".$row[2]." height='100' width='100' />";	
			
		}
		//echo "</td></tr>";
		?>
		
		<?php
		
		//echo "</table>";
?>
</body>
</html>
