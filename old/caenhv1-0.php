<html>
<head>
<title>K1.8 status caenhv1-0</title>
<link rel="stylesheet" type="text/css" href="body.css">
   <script src="http://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   </head>
   <body>
   <!-- Begin Container -->
   <div id="container">

   <!-- Side Menu -->
   <div id="nav">
   <?php include("side_menu.php"); ?>
</div>

<!-- Content -->
<div id="content">
   <script type="text/javascript">
   function showTable(){
   $.ajax({
     url: 'php/make_caenhv_table.php?board=Mod. A1535&desc=Neg. 3.5KV 3mA&host=192.168.30.10&type=SY2527&crate=1&slot=0&maxch=24'
	 })
   .then(
	 function(html){
	   document.getElementById("content").innerHTML = html;
	   showClock();
	 },
	 function(){
	   document.getElementById("content").innerHTML = 'ERROR!!';
	 });
   setTimeout("showTable()",30000);
 }
showTable();
</script>
</div>

<!-- End Container -->
</div>
</body>
</html>
