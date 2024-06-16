<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<link rel="stylesheet" href="css/slimbox2.css" type="text/css" media="screen" /> 
<script type="text/JavaScript" src="js1/slimbox2.js"></script> 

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
/*session_start();
$_SESSION["notuse"]="don't use it";*/

?>
<div>
      			<table id="gallery" class="nobullet" width="200" align="center">
                    <tr>         
						<td><a href="image/fooddetail1.png" rel="lightbox[portfolio]"><img src="image/food.jpg" alt="Gallery Image 1" height="250" width="250"/>Catering</a></td><td></td><td></td>
						<td><a href="image/vidhidetail.png" rel="lightbox[portfolio]"><img src="image/vidhi3.jpg" alt="Gallery Image 2" height="250" width="250"/>Vidhi</a></td><td></td><td></td>
						<td><a href="image/hoteldetail.png" rel="lightbox[portfolio]"><img src="image/hotel.jpg" alt="Gallery Image 1" height="250" width="250"/>Hotel</a></td><td></td><td></td>
						<td><a href="image/servicesdetail.png" rel="lightbox[portfolio]"><img src="image/services.png" alt="Gallery Image 1" height="250" width="250"/>Services</a></td>
                    </tr>
                   <tr class="no_margin_right">
                    	<td><a href="image/halldetail.png" rel="lightbox[portfolio]"><img src="image/mandap.jpg" alt="Gallery Image 2" height="250" width="250"/>Hall</a></td><td></td><td></td>
						<td><a href="image/mehndidetail1.png" rel="lightbox[portfolio]"><img src="image/mehndi.jpg" alt="Gallery Image 1" height="250" width="250"/>Mehndi</a></td><td></td><td></td>
						<td><a href="image/photographerdetail.png" rel="lightbox[portfolio]"><img src="image/camera.jpg" alt="Gallery Image 1" height="250" width="250"/>Photography</a></td><td></td><td></td>
                    </tr>
					
					</table>
					</div>
<!--<form name="frmplandetail" action="grid_plan_booking.php" method="post" id="plandetail">
<table width="200" align="center">
  <tr>
    <td><a href="index.php?page=food_detail.php"><img src="image/Chrysanthemum.jpg" height="100" width="100"/><br />Catering</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=vidhi_detail.php"><img src="image/Hydrangeas.jpg" height="100" width="100" /><br />Vidhi</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=hotel_detail.php"><img src="image/Jellyfish.jpg" height="100" width="100" /><br />Hotel</a></td>
	<td></td><td></td>
	<!--<td><a href="index.php?page=service_detail.php"><img src="image/Penguins.jpg" height="100" width="100" /><br />Services</a></td>
	<td></td>-->
 <!-- </tr>
  <tr>
	<td><a href="index.php?page=hall_detail.php"><img src="image/Koala.jpg" height="100" width="100" /><br />Hall</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=mehndi_detail.php"><img src="image/Desert.jpg" height="100" width="100" /><br />Mehendi</a></td>
	<td></td><td></td>
	<td><a href="index.php?page=photography_detail.php"><img src="image/Tulips.jpg" height="100" width="100" /><br />Photography</a></td>
  </tr>
  <tr>
  </tr>
  <tr>
  </tr>
  <tr>
  </tr>
  <tr>
  	
  	<td align="right" colspan="6"><input type="submit" name="btnsubmit" value="Submit" /></td>
  </tr>
</table>


</form>-->
</body>
</html>
