<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Google Maps API Example: Simple Geocoding</title>
    <link href="../css/style.css" rel="stylesheet">
    <script src="//maps.google.com/maps?file=api&amp;v=2.x&amp;key=AIzaSyCou5dhAdvnDI70qMmSSj-JkqQd88MHBlo" type="text/javascript"></script>
    <script type="text/javascript">

    var map = null;
    var geocoder = null;

    function initialize() {
      if (GBrowserIsCompatible()) {
        map = new GMap2(document.getElementById("map_canvas"));
        map.setCenter(new GLatLng(37.4419, -122.1419), 13);
        geocoder = new GClientGeocoder();
      }
    }

    function showAddress(address) {
      if (geocoder) {
        geocoder.getLatLng(
          address,
          function(point) {
            if (!point) {
              alert(address + " not found");
            } else {
              map.setCenter(point, 13);
              var marker = new GMarker(point);
              map.addOverlay(marker);

              // As this is user-generated content, we display it as
              // text rather than HTML to reduce XSS vulnerabilities.
              marker.openInfoWindow(document.createTextNode(address));
            }
          }
        );
      }
    }
    </script>
  </head>

  <body onLoad="initialize()" onUnload="GUnload()">
  <?php
session_start();
if(!isset($_SESSION["regi_id"]))
{
echo "<script>alert('Please Login!');document.location='../index.php?page=home.php'</script>";
exit();
}
?>
    <form action="#" onSubmit="showAddress(this.address.value); return false">
      <table align="center">
	  <tr>
	  <td><font size="+1" color="#666666" >Enter Address :&nbsp;&nbsp;</font>
        <input type="text" size="60" name="address" value="1600 Amphitheatre Pky, Mountain View, CA"  align="middle"/>
        <input type="submit" value="Go!" align="middle"/>
		</td>
		</tr>
      <tr>
      <td><div id="map_canvas" style="width: 500px; height: 300px" align="center"></div></td>
	  </tr>
	  </table>
    </form>
  </body>
</html>

