<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script src="validation/js/jquery-latest.js"></script>
<script src="validation/js/jquery.validate.min.js"></script>
<script  src="validation/js/script.js"></script>
<link href="validation/css/bootstrap.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<!--<script type="text/javascript" src="includes/jquery-1.7.2.js"></script>
<script type="text/javascript" src="includes/ckeditor/ckeditor.js"></script>-->

<!--<script type="text/javascript" src="js1/jquery-1.3.2.js"></script>
<script type="text/javascript" src="js1/jquery.validate.js"></script>
 <script type="text/javascript">

$.validator.setDefaults({

	submitHandler: function() { document.frmreg.submit();}

});




$().ready(function() {

	// validate the comment form when it is submitted

	$("#commentForm").validate();

	

	// validate signup form on keyup and submit

	$("#enquiry").validate({

		rules: {
			txtname:"required",
			txtemail:"required",
			txtcontactno:"required",
			txtenquiry:"required",
			},
	

					
			
		messages: {

			txtname: "Please Enter  name",
			txtemail: "Please Enter email address",
			txtcontactno: "Please Enter phone number",
			txtenquiry: "Please Enter enquiry",
			
			}


	});
	//code to hide topic selection, disable for demo

	var newsletter = $("#newsletter");

	// newsletter topics are optional, hide at first

	var inital = newsletter.is(":checked");

	var topics = $("#newsletter_topics")[inital ? "removeClass" : "addClass"]("gray");

	var topicInputs = topics.find("input").attr("disabled", !inital);

	// show when newsletter is checked

	newsletter.click(function() {

		topics[this.checked ? "removeClass" : "addClass"]("gray");

		topicInputs.attr("disabled", !this.checked);

	});

});
</script>
<script type="text/javascript">
function validation()
{
var a = document.frmenquiry.txtname.value;
if(a=="")
{
alert("Please Enter Your Name");
document.frmenquiry.txtname.focus();
return false;
}
if(!isNaN(a))
{
alert("Please Enter Correct Name");
document.frmenquiry.txtname.select();
return false;
}
}
</script>

<script type="text/javascript">
function validation()
{
var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i
var b=emailfilter.test(document.frmenquiry.txtemail.value);
if(b==false)
{
alert("Please Enter a valid Mail ID");
document.frmenquiry.txtemail.focus();
return false;
}
}
</script>

<script type="text/javascript">
function validation()
{
var a = document.frmenquiry.txtcontactno.value;
if(a=="")
{
alert("please Enter the Contact Number");
document.frmenquiry.txtcontactno.focus();
return false;
}
if(isNaN(a))
{
alert("Enter the valid Mobile Number(Like : 9566137117)");
document.frmenquiry.txtcontactno.focus();
return false;
}
if((a.length < 1) || (a.length > 10))
{
alert(" Your Mobile Number must be 1 to 10 Integers");
document.frmenquiry.txtcontactno.select();
return false;
}
}
</script>
</head>-->

<body>
<?php
/*session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php';</script>";
exit();
}*/
?>
<form name="frmenquiry" action="insert_enquiry.php" method="post" id="enquiry" >
<table width="400" align="center">
    <tr>
	<td>
  	<fieldset>
	<legend><font size="+1" color="#B9005C">ENQUIRY</font></legend>
	<table> 
  <tr>
    <td><font size="+1" color="#666666" >Name</font></td>
    <td><input type="text" name="txtname" placeholder="Name" autocomplete="off" style="width:155px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Email&nbsp;Id</font></td>
    <td><input type="text" name="txtemail" placeholder="Email Address" autocomplete="off" style="width:155px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Contact&nbsp;No.</font></td>
    <td><input type="text" name="txtcontactno" placeholder="Phone No" autocomplete="off" style="width:155px"/></td>
  </tr>
  <tr>
    <td><font size="+1" color="#666666" >Enquiry</font></td>
    <td><!--<textarea name="txtenquiry" ><?php //echo $_REQUEST["desc"];?></textarea>--><textarea name="txtenquiry" cols="15" rows="10" style="width:155px"></textarea></td>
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
