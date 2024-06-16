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
<form>
<table align="center">
<tr align="center"><td>
					<h3>Location </h3>
            		903,Sakar-Iv,<br />
            		Opp Townhall,<br />
            		Near Sanyas Ashram,<br />
					Ellishbridge,<br/>
					Ahmedabad,<br/>
					Gujarat.<br/>
            
					<strong>Phone:</strong> 079-26586615<br />
            		<strong>Email:</strong> <a href="">prakash_tta@yahoo.co.in</a><br/>
					<br/>
					<iframe width="425" height="350" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=903,sakar+IV,ellishbridge,Ahmedabad,+Gujarat,+India&amp;aq=&amp;sll=23.01402,72.561951&amp;sspn=0.357709,0.676346&amp;ie=UTF8&amp;hq=903,sakar+IV,ellishbridge,Ahmedabad,+Gujarat,+India&amp;ll=23.023532,72.571791&amp;spn=0.006295,0.006295&amp;t=m&amp;output=embed"></iframe>
					</td>
	</tr>
	</table>
</form>
</body>
</html>
