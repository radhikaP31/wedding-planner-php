<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link href="../css/style.css" rel="stylesheet">
<script type="text/javascript">
/*$(document).ready(function() {
    var colorOrig=$(".forum").css('background');
    $(".forum").hover(
    function() {
        //mouse over
        $(this).css('background', '#ff0')
    }, function() {
        //mouse out
        $(this).css('background', colorOrig)
    });
});*/
</script>
<style type="text/css">
/*.forum{
    background:#f0f;
}*/
</style>
</head>

<body>

<?php
/*session_start();
$_SESSION["notuse"]="don't use it";*/

?>
<?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmplandetail" action="../user/index.php?page=grid_plan_booking.php" method="post" id="plandetail">
<table width="600" align="center">
  <tr>
  	<!--<div class="forum">dfgdffd</div>-->
    <td><a href="index.php?page=food_detail.php"><img src="../image/foodbw.jpg" height="250" width="250" onmouseover="this.src='../image/food.jpg';" onmouseout="this.src='../image/foodbw.jpg';"/>Catering</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=vidhi_detail.php"><img src="../image/vidhibw.jpg" height="250" width="250" onmouseover="this.src='../image/vidhi3.jpg';" onmouseout="this.src='../image/vidhibw.jpg';"/><br />Vidhi</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=hotel_detail.php"><img src="../image/hotelbw.jpg" height="250" width="250" onmouseover="this.src='../image/hotel.jpg';" onmouseout="this.src='../image/hotelbw.jpg';"/><br />Hotel</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=service_detail.php"><img src="../image/servicesbw.jpg" height="250" width="250" onmouseover="this.src='../image/services.png';" onmouseout="this.src='../image/servicesbw.jpg';"/><br />Services</a></td>
	<td></td>
</tr>

<tr></tr>
  <tr>
	<td><a href="index.php?page=hall_detail.php"><img src="../image/mandapbw (3).jpg" height="250" width="250" onmouseover="this.src='../image/mandap.jpg';" onmouseout="this.src='../image/mandapbw (3).jpg';" /><br />Hall</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=mehndi_detail.php"><img src="../image/mehndibw.jpg" height="250" width="250" onmouseover="this.src='../image/mehndi.jpg';" onmouseout="this.src='../image/mehndibw.jpg';"/><br />Mehendi</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=photography_detail.php"><img src="../image/camerabw.jpg" height="250" width="250" onmouseover="this.src='../image/camera.jpg';" onmouseout="this.src='../image/camerabw.JPG';"/><br />Photography</a></td>
  </tr>
  <tr>
  <tr>
  	
  	<td align="right" colspan="4"><input type="submit" name="btnsubmit" value="Submit" /></td>
  </tr>
</table>


</form>
</body>
</html>
