<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script src="../validation/js/jquery-latest.js"></script>
<script src="../validation/js/jquery.validate.min.js"></script>
<script  src="../validation/js/script.js"></script>
<link href="../validation/css/bootstrap.css" rel="stylesheet"> 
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
<form method="post" action="cancelation_alert.php" id="cancelbooking">
<table align="center">
		<tr>
			<td>
			<fieldset>
			<legend>CANCELLATION</legend>
			<table>
				<tr>
					<td>
						Payment&nbsp;No.
					</td>
					<td>
						<input type="text" name="txtpaymentno"/>
					</td>
				</tr>
				<tr>
					<td>
						User&nbsp;Name
					</td>
					<td>
						<input type="text" name="txtuname"/>
					</td>
				</tr>
				<tr>
				<td colspan="2" align="center">
					<input type="submit" name="btncancelsubmit" value="Submit" />
				</td>
				</tr>
				</table>
			</fieldset>
			
	</table>
	</form>
</body>
</html>
