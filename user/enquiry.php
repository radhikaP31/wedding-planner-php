<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script src="../validation/js/jquery-latest.js"></script>
<script src="../validation/js/jquery.validate.min.js"></script>
<script  src="../validation/js/script.js"></script>
<link href="../validation/css/bootstrap.css" rel="stylesheet">
<script type="text/javascript" src="../includes/jquery-1.7.2.js"></script>
<script type="text/javascript" src="../includes/ckeditor/ckeditor.js"></script>
<link href="../css/style.css" rel="stylesheet">
</head>

<body>
<?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php';</script>";
exit();
}
?>
<form name="frmenquiry" action="insert_enquiry.php" method="post" id="enquiry">
<table width="600" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><font size="+1" color="#B9005C">ENQUIRY</font></legend>
	<table> 
  <tr>
    <td><font size="+1" color="#666666" >Name</font></td>
    <td><input type="text" name="txtname"  placeholder="Name" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Email&nbsp;Id</font></td>
    <td><input type="text" name="txtemail" placeholder="Email Address" autocomplete="off" style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Contact&nbsp;No.</font></td>
    <td><input type="text" name="txtcontactno" placeholder="Phone No." autocomplete="off"style="width:400px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Enquiry</font></td>
    <td><textarea name="txtenquiry" cols="15" rows="10" style="width:400px"></textarea><!--<textarea name="txtenquiry" ><?php //echo $_REQUEST["desc"];?></textarea>--></td>
  </tr>
  <tr>
    <td></td>
    <td><input type="submit" name="btnsend" value="Send" /></td>
  </tr>
  </table>
  </fieldset>
</table>

</form>
<!--<script type="text/javascript">
CKEDITOR.replace( 'txtenquiry',
{
	filebrowserBrowseUrl : 'includes/ckeditor/kcfinder/browse.php?type=File',
	filebrowserImageBrowseUrl : 'includes/ckeditor/kcfinder/browse.php?type=Images',
	filebrowserFlashBrowseUrl : 'includes/ckeditor/kcfinder/browse.php?type=Flash',
	height :75,
	width :10,
	//filebrowserUploadUrl : '../includes/ckeditor/kcfinder/upload.php
});</script>-->
</body>
</html>
