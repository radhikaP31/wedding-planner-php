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
<div id="templatemo_main">
      			<ul id="gallery" class="nobullet">
                    <li>
                    	<a href="../image/photo_gallery/wed3.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed3.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed1.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed1.jpg" alt="Gallery Image 2" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed4.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed4.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed5.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed5.jpg" alt="Gallery Image 2" height="200" width="200"/></a>
                    </li>
                    <li class="no_margin_right">
                    	<a href="../image/photo_gallery/wed6.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed6.jpg" alt="Gallery Image 2" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed7.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed7.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed8.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed8.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed11.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed11.jpg" alt="Gallery Image 2" height="200" width="200"/></a>
                    </li>
					<li class="no_margin_right">
                    	<a href="../image/photo_gallery/wed13.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed13.jpg" alt="Gallery Image 2" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed15.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed15.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed16.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed16.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed17.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed17.jpg" alt="Gallery Image 2" height="200" width="200"/></a>
                    </li>
					<li class="no_margin_right">
                    	<a href="../image/photo_gallery/wed18.png" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed18.png" alt="Gallery Image 2" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed19.png" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed19.png" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed10.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed10.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed24.png" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed24.png" alt="Gallery Image 2" height="200" width="200"/></a>
                    </li>
					<li class="no_margin_right">
                    	<a href="../image/photo_gallery/wed21.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed21.jpg" alt="Gallery Image 2" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed22.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed22.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed23.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed23.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed25.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed25.jpg" alt="Gallery Image 2" height="200" width="200"/></a>
                    </li>
					<li class="no_margin_right">
                    	<a href="../image/photo_gallery/wed29.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed29.jpg" alt="Gallery Image 2" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed31.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed31.jpg" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed33.png" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed33.png" alt="Gallery Image 1" height="200" width="200"/></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="../image/photo_gallery/wed28.jpg" rel="lightbox[portfolio]"><img src="../image/photo_gallery/wed28.jpg" alt="Gallery Image 2" height="200" width="200"/></a>
                    </li>
					</ul>
					</div>
</body>
</html>

