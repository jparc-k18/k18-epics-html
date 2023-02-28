<!DOCTYPE html>
<html>
<head>
<title>K1.8 status CAENHV</title>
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
     url: 'php/make_caenhv_table.php' + window.location.search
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
