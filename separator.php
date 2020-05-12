<html>
<head>
<title>K1.8 status ess</title>
<link rel="stylesheet" type="text/css" href="body.css">
   <script src="http://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   <script type="text/javascript">
     var audioElem;
     function playSound(){
       audioElem = new Audio();
       audioElem.src = "alarm_sound.wav";
       audioElem.play();
     }
   </script>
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
   function getEssStatus(){
   var status;
   $.ajax({
     url: 'php/get_ess_status.php'
	 })
   .then(
	 function(html){
	   status = Number(html);
	   if(status>0){
	       playSound();
	   }
	   console.log(status);
	 },
	 function(){
	 });
   }
   function showTable(){
   var opt = location.search;
   $.ajax({
     url: 'php/make_separator_table.php'
	 })
   .then(
	 function(html){
	   document.getElementById("content").innerHTML = html;
	   showClock();
	   if(opt=="?sound=on"){
	     getEssStatus();
	   }
	 },
	 function(){
	   document.getElementById("content").innerHTML = 'ERROR!!';
	 }
	 );
   if(opt=="?sound=on"){
     setTimeout("showTable()",10000);
   }else{
     setTimeout("showTable()",30000);
   }
 }
showTable();

</script>
</div>

<!-- End Container -->
</div>
</body>
</html>
