<?php
	ob_start();
?>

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
<script type="text/javascript">
    function showIt(imgsrc)
    {
        document.getElementById('imageshow').src=imgsrc;
        document.getElementById('imageshow').style.display='block';
    }

    function hideIt()
    {
       document.getElementById('imageshow').style.display='none';
    }

    var message = "Sorry! cannot copy image";
    function clickIE4() {
        if (event.button == 2)
        { alert(message); return false; } 
    }
    function clickNS4(e) {
        if (document.layers || document.getElementById && !document.all) {
            if (e.which == 2 || e.which == 3) {
                alert(message); return false;
            }
        }
    }
    if (document.layers) {
        document.captureEvents(Event.MOUSEDOWN);
        document.onmousedown = clickNS4;
    }
    else if
         (document.all && !document.getElementById) {
        document.onmousedown = clickIE4;
    }
    document.oncontextmenu = new Function("alert(message); return false") 
	
	
    var message = "Sorry! cannot copy image";
    function clickIE4() {
        if (event.button == 2)
        { alert(message); return false; } 
    }
    function clickNS4(e) {
        if (document.layers || document.getElementById && !document.all) {
            if (e.which == 2 || e.which == 3) {
                alert(message); return false;

            }
        }
    }
    if (document.layers) {
        document.captureEvents(Event.MOUSEDOWN);
        document.onmousedown = clickNS4;
    }
    else if
         (document.all && !document.getElementById) {
        document.onmousedown = clickIE4;
    }
    document.oncontextmenu = new Function("alert(message); return false") 

</script>
<meta name="keywords" content="" />
<meta name="description" content="" />
<script type="text/javascript" src="jquery-1.7.1.min.js"></script>

<link href="http://fonts.googleapis.com/css?family=Source+Sans+Pro:200,300,400,600,700,900|Varela+Round" rel="stylesheet" />
<link href="default.css" rel="stylesheet" type="text/css" media="all" />
<link href="fonts.css" rel="stylesheet" type="text/css" media="all" />
<!--[if IE 6]>
<link href="default_ie6.css" rel="stylesheet" type="text/css" />
<![endif]-->
<script type="text/javascript" src="simple-jquery-slideshow/jquery-1.2.6.min.js"></script>

<script type="text/javascript">

function slideSwitch() {
    var $active = $('#slideshow IMG.active');

    if ( $active.length == 0 ) $active = $('#slideshow IMG:last');

    // use this to pull the images in the order they appear in the markup
    var $next =  $active.next().length ? $active.next()
        : $('#slideshow IMG:first');

    $active.addClass('last-active');

    $next.css({opacity: 0.0})
        .addClass('active')
        .animate({opacity: 1.0}, 1000, function() {
            $active.removeClass('active last-active');
        });
}

$(function() {
    setInterval( "slideSwitch()", 8000 );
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
				<h1><a href="index.php?page=home.php">wedding planner</a></h1>
				<p>Plan your dream wedding</p>
			</div>
			<div id="social">
			<ul class="contact">
				<li class="current_page_item"><a href="index.php?page=registration.php" accesskey="1" title="">Registration</a></li>
				<li><a href="index.php?page=login.php" accesskey="1" title="">Login</a></li>
				
			</ul>
		</div>
			
		</div>
		<div id="menu" class="container">
			<ul>
				<li class="current_page_item"><a href="index.php?page=home.php" accesskey="1" title="">Home</a></li>
				<li><a href="index.php?page=plandetail_general.php" accesskey="1" title="">Plan Detail</a></li>
				<li><a href="index.php?page=gallery.php" accesskey="2" title="">Gallery</a></li>
				<li><a href="index.php?page=enquiry.php" accesskey="3" title="">Enquiry</a></li>
				<li><a href="index.php?page=contactus.php" accesskey="4" title="">Contact Us</a></li>
				<!--<li><a href="index.php?page=check.php" accesskey="5" title="">Checkbox</a></li>-->
			</ul>
		</div>
	</div>
	
	<div id="page" class="container">
		<div id="slideshow">
    <img src="images/weddingplanner.jpg" alt="Slideshow Image 1" class="active" height="400" width="900"/>
    <img src="images/slide1.jpg" alt="Slideshow Image 2" height="400" width="900"/>
    <img src="images/slide.jpg" alt="Slideshow Image 3" height="400" width="900"/>
    <img src="images/flowers.jpg" alt="Slideshow Image 4" height="400" width="900"/>
	 <img src="images/rosering.jpg" alt="Slideshow Image 2" height="400" width="900"/>
    <img src="images/shandle.jpg" alt="Slideshow Image 3" height="400" width="900"/>
	</div>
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
			
			</div>
			
	</div>

</div>
<div id="footer">
	<p>weddingplanner.com</p>
</div>
</body>
</html>
