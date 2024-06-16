<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<script type="text/javascript"> 
function fun_total()
	{
		var price=document.getElementById("txtprice").value;
		var person=document.getElementById("txtperson").value;
		var total=price*person;
		document.getElementById("txttotal").value=total;
		
	}
</script>
</head>

<body>
<?php
error_reporting(E_ALL ^ E_NOTICE);
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
<form name="frmgridplanbooking" method="post">
<table border="1" align="center">
<tr>
<td colspan="2">

<?php
	session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	$t1=0;
	$t2=0;
	$t3=0;
	$t4=0;
	$t5=0;
	$t6=0;
	$t7=0;
	$f=0;
	$v=0;
	$hm=0;
	$hl=0;
	$m=0;
	$p=0;
	$s=0;
	if(isset($_SESSION["food"])=="food")
	{
		$c->sql="select * from food_transaction ft,subfood_master sf where ft.subfood_id=sf.subfood_id and ft.sess_id='".session_id()."' and ft.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from food_transaction where foodtrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<th>Title</th>";
	echo "<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Price</th>";
	echo "<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Delete</th>";
	echo "<tr>";
	echo "<td><b>Food Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";
	
	while($row=mysqli_fetch_array($c->res))
	{
		
		echo "<tr>";
		//echo "<td><input type='text' name='foodid' value=".$row[0]." /></td>";
		$f=$row[0];
		echo "<td>".$row[9]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[5]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";
		echo "</tr>";
		
	}
	echo "<tr>";
	$c->sql="select sum(ft.price) as total from food_transaction ft,subfood_master sf where ft.subfood_id=sf.subfood_id and ft.sess_id='".session_id()."' and ft.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row1=mysqli_fetch_array($c->res);
	
	echo "<td><b>Total Amount : </b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row1["total"]."</td>";
	$t1=$row1["total"];
	echo "</tr>";
	echo "<tr></tr>";
	echo "</table>";	
	}
	
	if(isset($_SESSION["vidhi"])=="vidhi")
	{
		$c->sql="select * from vidhi_transaction vt,vidhi_master v where vt.vidhi_id=v.vidhi_id and vt.sess_id='".session_id()."' and vt.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from vidhi_transaction where vidhitrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<tr>";
	echo "<td><b>Vidhi Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";
	
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		//echo "<td><input type='text' name='vidhiid' value=".$row[0]." /></td>";
		$v=$row[0];
		echo "<td>".$row[8]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[5]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";
		echo "</tr>";
	}
	echo "<tr>";
	$c->sql="select sum(vt.charge) as total from vidhi_transaction vt,vidhi_master v where vt.vidhi_id=v.vidhi_id and vt.sess_id='".session_id()."' and vt.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row1=mysqli_fetch_array($c->res);
	echo "<td><b>Total Amount : </b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row1["total"]."</td>";
	$t2=$row1["total"];
	echo "</tr>";
	echo "</table>";
	}
	
	if(isset($_SESSION["hotel"])=="hotel")
	{
		$c->sql="select * from hotel_transaction ht,hotel_master h where ht.hotel_id=h.hotel_id and ht.sess_id='".session_id()."' and ht.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from hotel_transaction where hoteltrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<tr>";
	echo "<td><b>Hotel Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";
	
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		//echo "<td><input type='text' name='hotelid' value=".$row[0]." /></td>";
		$hm=$row[0];
		echo "<td>".$row[8]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[6]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";
		echo "</tr>";
	}
	echo "<tr>";
	$c->sql="select sum(ht.charge) as total from hotel_transaction ht,hotel_master h where ht.hotel_id=h.hotel_id and ht.sess_id='".session_id()."' and ht.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row3=mysqli_fetch_array($c->res);
	echo "<td><b>Total Amount : </b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row3["total"]."</td>";
	$t3=$row3["total"];
	echo "</tr>";
	echo "</table>";
	}	
	
	if(isset($_SESSION["hall"])=="hall")
	{
		$c->sql="select * from hall_transaction hlt,hall_master hl where hlt.hall_id=hl.hall_id and hlt.sess_id='".session_id()."' and hlt.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from hall_transaction where halltrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<tr>";
	echo "<td><b>Hall Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";
	
	
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		//echo "<td><input type='text' name='hallid' value=".$row[0]." /></td>";
		$hl=$row[0];
		echo "<td>".$row[7]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[5]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";
		echo "</tr>";
	}
	echo "<tr>";
	$c->sql="select sum(hlt.charge) as total from hall_transaction hlt,hall_master hl where hlt.hall_id=hl.hall_id and hlt.sess_id='".session_id()."' and hlt.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row4=mysqli_fetch_array($c->res);
	echo "<td><b>Total Amount</b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row4["total"]."</td>";
	$t4=$row4["total"];
	echo "</tr>";
	echo "</table>";
	}
	
	if(isset($_SESSION["mehndi"])=="mehndi")
	{
		$c->sql="select * from mehndi_transaction mt,mehndi_master m where mt.mehndi_id=m.mehndi_id and mt.sess_id='".session_id()."' and mt.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from mehndi_transaction where mehnditrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<tr>";
	echo "<td><b>Mehndi Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";
	
	
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		//echo "<td><input type='text' name='mehndiid' value=".$row[0]." /></td>";
		$m=$row[0];
		echo "<td>".$row[8]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[5]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";		
		echo "</tr>";
	}
	echo "<tr>";
	$c->sql="select sum(mt.charge) as total from mehndi_transaction mt,mehndi_master m where mt.mehndi_id=m.mehndi_id and mt.sess_id='".session_id()."' and mt.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row5=mysqli_fetch_array($c->res);
	echo "<td><b>Total Amount :</b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row5["total"]."</td>";
	$t5=$row5["total"];
	echo "</tr>";
	echo "</table>";
	}
	
	if(isset($_SESSION["service"])=="service")
	{
		$c->sql="select * from service_transaction st,service_master sm where st.service_id=sm.service_id and st.sess_id='".session_id()."' and st.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from service_transaction where servicetrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<tr>";
	echo "<td><b>Service Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";

	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		//echo "<td><input type='text' name='mehndiid' value=".$row[0]." /></td>";
		$s=$row[0];
		echo "<td>".$row[7]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[5]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";		
		echo "</tr>";
	}
	echo "<tr>";
	$c->sql="select sum(st.charge) as total from service_transaction st,service_master sm where st.service_id=sm.service_id and st.sess_id='".session_id()."' and st.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row6=mysqli_fetch_array($c->res);
	echo "<td><b>Total Amount</b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row6["total"]."</td>";
	$t6=$row6["total"];
	echo "</tr>";
	echo "</table>";
	}
	
	if(isset($_SESSION["photo"])=="photo")
	{
		$c->sql="select * from photography_transaction pt,photography_master p where pt.photography_id=p.photography_id and pt.sess_id='".session_id()."' and pt.regi_id=".$_SESSION["regi_id"]."";
		$c->select_query($c->sql);
		if(isset($_REQUEST["id"]))
		{
			$c->sql="delete from photography_transaction where photographytrans_id=".$_REQUEST["id"]."";
			$c->insert_update_delete($c->sql);
			echo "<script>alert('Data deleted!');document.location='index.php?page=grid_plan_booking.php'</script>";
		}
	echo "<table>";
	echo "<tr>";
	echo "<td><b>Photo Detail : </b></td>";
	echo "</tr><tr>";
	echo "</tr>";
	
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<tr>";
		//echo "<td><input type='text' name='photoid' value=".$row[0]." /></td>";
		$p=$row[0];
		echo "<td>".$row[7]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row[5]."</td>";
		echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='grid_plan_booking.php?id=".$row[0]."'>Delete</a></td>";
		
	}
	$_SESSION["pid"]=$row[0];
	$_SESSION["total"]=$row["total"];
	echo "</tr>";
	
	echo "<tr>";
	$c->sql="select sum(pt.charge) as total from photography_transaction pt,photography_master p where pt.photography_id=p.photography_id and pt.sess_id='".session_id()."' and pt.regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	$row7=mysqli_fetch_array($c->res);
	echo "<td><b>Total Amount :</b></td>";
	echo "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$row7["total"]."</td>";
	$t7=$row7["total"];
	echo "</tr>";
	echo "</table>";
	}
	
	echo "<table>";
	echo "<tr></tr>";
	echo "<tr><td><b><i>Total Price :</i></b></td>";
	echo "<td>";
	echo $ftotal=$t1+$t2+$t3+$t4+$t5+$t6+$t7;
	echo "</td>";
	echo "</tr>";
	echo "<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href='insert_payment.php?&total=".$ftotal."&f=".$f."&v=".$v."&h=".$hm."&hl=".$hl."&m=".$m."&p=".$p."&s=".$s."'>Payment</a></td></tr>";
	
	echo "</table>";
	echo "</td></tr>";
	echo "</table>"
	
?>
</form>
</body>
</html>
