<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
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
	<h2 align="center" ><font style="font-style:italic" color="#CA0065">Wedding Planner</font></h2>
	<br /><br/>
	<p>The one event in your life that ought to be truly glorious is your Wedding. Breaking from the monotony of having a 
	   conventional wedding, The weddingplanner.com specializes in planning modern, exceptional and chic weddings. We bring 
	   a fresh perspective and innovative approach to wedding design, wedding planning & management, merged with traditional 
	   wedding planning and etiquette.</p>

	<p>We turn your day of love into an unforgettable event and a day you will cherish for the rest of your life. At The 
	   weddingplanner.com we work as ateam to give you the perfect wedding day as envisioned by you. We focus on getting to 
	   know you, your preferences, likes and dislikes and customize the entire wedding experience as per your needs. Passionate 
	   about what we do, we strive to ensure all our celebrations are exceptional right from the initial preparation to the 
	   wedding day itself.</p>

   <p>Our team works with you on each and every detail of the event. Whether it's a small and intimate beach wedding you desire 
      or a lavish-extravaganza our team has the knowledge and resources to help you create the wedding of your dreams.</p>

</body>
</html>
