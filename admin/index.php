
<?php
ob_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<!--
Design by Free CSS Templates
http://www.freecsstemplates.org
Released for free under a Creative Commons Attribution 2.5 License

Name       : Reciprocal 
Description: A two-column, fixed-width design with dark color scheme.
Version    : 1.0
Released   : 20140119

-->
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title></title>
<meta name="keywords" content="" />
<meta name="description" content="" />
<script type="text/javascript" src="jquery-1.7.1.min.js"></script>

<link href="http://fonts.googleapis.com/css?family=Source+Sans+Pro:200,300,400,600,700,900|Varela+Round" rel="stylesheet" />
<link href="../default.css" rel="stylesheet" type="text/css" media="all" />
<link href="../fonts.css" rel="stylesheet" type="text/css" media="all" />
<!--[if IE 6]>
<link href="default_ie6.css" rel="stylesheet" type="text/css" />
<![endif]-->
<script type="text/javascript" src="../simple-jquery-slideshow/jquery-1.2.6.min.js"></script>

<script type="text/javascript">

/*** 
    Simple jQuery Slideshow Script
    Released by Jon Raasch (jonraasch.com) under FreeBSD license: free to use or modify, not responsible for anything, etc.  Please link out to me if you like it :)
***/

function slideSwitch() {
    var $active = $('#slideshow IMG.active');

    if ( $active.length == 0 ) $active = $('#slideshow IMG:last');

    // use this to pull the images in the order they appear in the markup
    var $next =  $active.next().length ? $active.next()
        : $('#slideshow IMG:first');

    // uncomment the 3 lines below to pull the images in random order
    
    // var $sibs  = $active.siblings();
    // var rndNum = Math.floor(Math.random() * $sibs.length );
    // var $next  = $( $sibs[ rndNum ] );


    $active.addClass('last-active');

    $next.css({opacity: 0.0})
        .addClass('active')
        .animate({opacity: 1.0}, 1000, function() {
            $active.removeClass('active last-active');
        });
}

$(function() {
    setInterval( "slideSwitch()", 5000 );
});

</script>

<style type="text/css">

/*** set the width and height to match your images **/

#slideshow {
    position:relative;
    height:350px;
	margin:10px 10px 50px 50px;
}

#slideshow IMG {
    position:absolute;
    top:0;
    left:0;
    z-index:8;
    opacity:0.0;
}

#slideshow IMG.active {
    z-index:10;
    opacity:1.0;
}

#slideshow IMG.last-active {
    z-index:9;
}

</style>
</head>
<body>
<div id="wrapper">
	<div id="header-wrapper">
		<div id="header" class="container">
			<div id="logo">
				<h1><a href="../admin/index.php?page=home.php">wedding planner</a></h1>
				<p>Plan your dream wedding</p>
			</div>
			<div id="social">
			<ul class="contact">
				<li><a href="../admin/index.php?page=change_pwd_admin.php">Change Password</a></li>
				<li><a href="../admin/index.php?page=enquiry_view.php">Enquiry</a></li>
				<li><a href="../logout.php" accesskey="1" title="">Logout</a></li>
				<!--<li><a href="#" accesskey="4" title="">Careers</a></li>
				<li><a href="#" accesskey="5" title="">Contact Us</a></li>-->
			</ul>
		</div>
			<!--<div id="social">
				<ul class="contact">
					<li><a href="#" class="icon icon-twitter"><span>Twitter</span></a></li>
					<li><a href="#" class="icon icon-facebook"><span></span></a></li>
					<li><a href="#" class="icon icon-dribbble"><span>Pinterest</span></a></li>
					<li><a href="#" class="icon icon-tumblr"><span>Google+</span></a></li>
					<li><a href="#" class="icon icon-rss"><span>Pinterest</span></a></li>
				</ul>
			</div>-->
		</div>
		<div id="menu" class="container1">
			<ul>
			
				<li class="current_page_item"><a href="../admin/index.php?page=home.php" accesskey="1" title="">Home</a></li>
				<li><a href="../admin/index.php?page=state.php" accesskey="1" title="">State</a></li>
				<li><a href="../admin/index.php?page=city.php" accesskey="2" title="">City</a></li>
				<li><a href="../admin/index.php?page=security.php" accesskey="3" title="">Security Question</a></li>
				<li><a href="../admin/index.php?page=food_master.php" accesskey="4" title="">Food</a></li>
				<li><a href="../admin/index.php?page=subfood_master.php" accesskey="5" title="">Subfood</a></li>
				
				<li><a href="../admin/index.php?page=hall_master.php" accesskey="1" title="">Hall</a></li>
				<li><a href="../admin/index.php?page=hotel_master.php" accesskey="2" title="">Hotel</a></li>
				<li><a href="../admin/index.php?page=vidhi_master.php" accesskey="3" title="">Vidhi</a></li>
				<li><a href="../admin/index.php?page=mehndi_master.php" accesskey="4" title="">Mehndi</a></li>
				<li><a href="../admin/index.php?page=photography_master.php" accesskey="5" title="">Photographer</a></li>
				<li><a href="../admin/index.php?page=photo_master.php" accesskey="4" title="">Photo Gallery</a></li>
				<li><a href="../admin/index.php?page=service_master.php" accesskey="4" title="">Service</a></li>
				<li><a href="../admin/index.php?page=service_image.php" accesskey="4" title="">Service Images</a></li>
				<li><a href="report/index.php" accesskey="4" title="">Reports</a></li>
				
			</ul>  
		</div>
	</div>
	
	<div id="page" class="container">
		<!--<div id="slideshow">
    <img src="../images/coupleblackwhite.jpg" alt="Slideshow Image 1" class="active" height="400" width="900"/>
    <img src="../images/flowers.jpg" alt="Slideshow Image 2" height="400" width="900"/>
    <img src="../images/couplesunset.jpg" alt="Slideshow Image 3" height="400" width="900"/>
    <img src="../images/flowers.jpg" alt="Slideshow Image 4" height="400" width="900"/>
	</div>-->
		<!--<div class="column1">-->
			<div class="title">
				<?php
				if(isset($_REQUEST["page"]))
				{
					include($_REQUEST["page"]);
				}
				else
				{
					include("home.php");
				}
				?>
				<!--<h2>Maecenas luctus</h2>
				<span class="byline">Pellentesque lectus gravida blandit</span>-->
			</div>
			<!--<p>This is <strong>Reciprocal</strong>, a free, fully standards-compliant CSS template designed by <a href="http://www.freecsstemplates.org/" rel="nofollow">FreeCSSTemplates.org</a>. The photos in this template are from <a href="http://fotogrph.com/"> Fotogrph</a>. This free template is released under a <a href="http://creativecommons.org/licenses/by/3.0/">Creative Commons Attributions 3.0</a> license, so you are pretty much free to do whatever you want with it (even use it commercially) provided you keep the links in the footer intact. Aside from that, have fun with it :) </p>
			<a href="#" class="button">Etiam posuere</a>-->
		<!--</div>-->
		
		<!--<div class="column3">
			<div class="title">
				<h2>Mauris vulputate</h2>
			</div>
			<img src="images/pic01.jpg" width="282" height="150" alt="" />
			<p>Phasellus tempor vehicula justo. Aliquam lacinia metus ut elit.</p>
			<a href="#" class="button">Etiam posuere</a>
		</div>
		<div class="column4">
			<div class="title">
				<h2>Praesent tempor</h2>
			</div>
			<img src="images/pic02.jpg" width="282" height="150" alt="" />
			<p>Quisque eleifend. Phasellus tempor vehicula justo. Aliquam lacinia metus.</p>
			<a href="#" class="button">Etiam posuere</a>
		</div>-->
	</div>
	<!--<div id="portfolio-wrapper">
		<div id="portfolio" class="container">
			<div class="title">
				<h2>Aenean elementum</h2>
				<span class="byline">Integer sit amet pede vel arcu aliquet pretium</span> </div>
			<div class="column1">
				<div class="box">
					<span class="icon icon-cloud-download"></span>
					<h3>Vestibulum venenatis</h3>
					<p>Fermentum nibh augue praesent a lacus at urna congue rutrum.</p>
					<a href="#" class="button">Etiam posuere</a> </div>
			</div>
			<div class="column2">
				<div class="box">
					<span class="icon icon-coffee"></span>
					<h3>Praesent scelerisque</h3>
					<p>Vivamus fermentum nibh in augue praesent urna congue rutrum.</p>
					<a href="#" class="button">Etiam posuere</a> </div>
			</div>
			<div class="column3">
				<div class="box">
					<span class="icon icon-globe"></span>
					<h3>Donec dictum metus</h3>
					<p>Vivamus fermentum nibh in augue praesent urna congue rutrum.</p>
					<a href="#" class="button">Etiam posuere</a> </div>
			</div>
			<div class="column4">
				<div class="box">
					<span class="icon icon-dashboard"></span>
					<h3>Mauris vulputate dolor</h3>
					<p>Rutrum fermentum nibh in augue praesent urna congue rutrum.</p>
					<a href="#" class="button">Etiam posuere</a> </div>
			</div>
		</div>
	</div>-->
</div>
<div id="footer">
	<p>weddingplanner.com</p>
</div>
</body>
</html>


