<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php
class connection	
{	
	var $con;
	var $db;
	var $sql;
	var $res;
	
	function connect()
	{
		error_reporting(E_ALL & ~E_NOTICE);
		$this->con=mysqli_connect("localhost","root","","wedding");
		if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
            exit();
        }	
		// $this->db=mysql_select_db("wedding",$this->con);
	}
	function select_query($str)
	{
		$this->sql = $str;
        $this->res = mysqli_query($this->con, $this->sql);
	}
	function insert_update_delete($str)
	{
		$this->sql = $str;
        mysqli_query($this->con, $this->sql);
	}
}
?>
</body>
</html>
