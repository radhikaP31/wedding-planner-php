<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?php
/*session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}*/
?>
<?php
	session_start();
	include_once("connection.php");
	$c=new connection();
	$c->connect();
	/*$c->sql="select * from vidhi_transaction vt,vidhi_master v where vt.vidhi_id=v.vidhi_id and regi_id=".$_SESSION["regi_id"]."";
	$c->select_query($c->sql);
	while($row=mysqli_fetch_array($c->res))
	{
		echo "<br/>";
		echo $row[8];
	}*/
	
	
	//$c->sql="select * from payment p,vidhi_transaction vt,vidhi_master vm,hotel_transaction ht,hotel_master hm,hall_transaction hlt,hall_master hlm,mehndi_transaction mt,mehndi_master mm,photography_transaction pt,photography_master pm where p.vidhitrans_id=vt.vidhitrans_id and vt.vidhi_id=vm.vidhi_id and p.hoteltrans_id=ht.hoteltrans_id and ht.hotel_id=hm.hotel_id and p.halltrans_id=hlt.halltrans_id and hlt.hall_id=hlm.hall_id and p.mehnditrans_id=mt.mehnditrans_id and mt.mehndi_id=mm.mehndi_id and p.photographytrans_id=pt.photographytrans_id and pt.photography_id=pm.photography_id and  p.regi_id=".$_SESSION["regi_id"]." and payment_id=47";
	$c->sql="select * from payment where regi_id=".$_SESSION["regi_id"]." and payment_id=47";
	//$c->sql="select * from payment p,vidhi_transaction vt,vidhi_master vm,hall_transaction hlt,hall_master hlm,mehndi_transaction mt,mehndi_master mm,photography_transaction pt,photography_master pm,food_transaction ft,subfood_master sm where p.vidhitrans_id=vt.vidhitrans_id and vt.vidhi_id=vm.vidhi_id and p.halltrans_id=hlt.halltrans_id and hlt.hall_id=hlm.hall_id and p.mehnditrans_id=mt.mehnditrans_id and mt.mehndi_id=mm.mehndi_id and p.photographytrans_id=pt.photographytrans_id and pt.photography_id=pm.photography_id and p.foodtrans_id=ft.foodtrans_id and ft.subfood_id=sm.subfood_id and p.regi_id=".$_SESSION["regi_id"]." and p.payment_id=50";
	$c->select_query($c->sql);
	echo "<table align='center' border='1'>";
	echo "<th>Payment Id</th>";
	
	echo "<th>Vidhi Name</th>";
	echo "<th>Hotel Name</td>";
	echo "<th>Hall Name</th>";
	echo "<th>Mehndi</td>";
	echo "<th>Photographer Name</th>";
	echo "<th>Food Name</td>";
	echo "<th>Date</th>";
	echo "<th>Total Amount</th>";
	while($row=mysqli_fetch_array($c->res))
	{
		/*echo "<tr>";
		echo "<td>".$row[0]."</td>";
		echo "<td>".$row[3]."</td>";
		echo "<td>".$row[19]."</td>";
		echo "<td>".$row[30]."</td>";
		echo "<td>".$row[44]."</td>";
		echo "<td>".$row[61]."</td>";
		echo "<td>".$row[70]."</td>";
		echo "<td>".$row[9]."</td>";
		echo "<td>".$row[10]."</td>";
		echo "</tr>";*/
		echo "<tr>";
		echo "<td>".$row[0]."</td>";
		echo "<td>".$row[3]."</td>";
		echo "<td>".$row[4]."</td>";
		echo "<td>".$row[5]."</td>";
		echo "<td>".$row[6]."</td>";
		echo "<td>".$row[7]."</td>";
		echo "<td>".$row[8]."</td>";
		echo "<td>".$row[9]."</td>";
		echo "<td>".$row[10]."</td>";
		echo "</tr>";
		/*echo "<tr>";
		echo "<td>".$row[0]."</td>";
		
		echo "<td>".$row[19]."</td>";
		echo "<td>".$row[5]."</td>";
		echo "<td>".$row[29]."</td>";
		echo "<td>".$row[46]."</td>";
		echo "<td>".$row[55]."</td>";
		echo "<td>".$row[65]."</td>";
		echo "<td>".$row[9]."</td>";
		echo "<td>".$row[10]."</td>";
		echo "</tr>";*/
		
	}
	echo "</table>";

?>
</body>
</html>
