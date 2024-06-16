

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<script type="text/javascript" src="jquery-1.7.2.js"></script>
<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
<body>
<textarea id="editor1" name="editor1"></textarea>
</body>
<script type="text/javascript">
CKEDITOR.replace( 'editor1',
{
	filebrowserBrowseUrl : 'ckeditor/kcfinder/browse.php?type=File',
	filebrowserImageBrowseUrl : 'ckeditor/kcfinder/browse.php?type=Images',
	filebrowserFlashBrowseUrl : 'ckeditor/kcfinder/browse.php?type=Flash', 
});</script>
</html>