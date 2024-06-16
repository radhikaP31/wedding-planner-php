<html>
	<head>
    	<title>
        	Demo Mp4 player
        </title>
        <script type="text/javascript" src="jwplayer.js"></script>
    </head>
    <body>
    	<div id="myElement">Loading the player...</div>

		<script type="text/javascript">
			jwplayer("myElement").setup({
			file: "Mentos Cola Theatre ad.flv",
			height: 270,
       		width: 480/*,
			image: "/uploads/myPoster.jpg"*/
   			 });
		</script>
    </body>
</html>