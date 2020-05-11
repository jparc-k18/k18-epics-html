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
	     var flag = <?php
	       $flag = 0;
	     function ess_status($NAME, $PV)
             {
	       global $flag;
	       exec("caget -w 1 -t $NAME:$PV:IMON", $val, $ret);
	       if($ret!=0 || $val[0]>50 || $val[0]<-10){
		 $flag += 1;
	       }
	     }
	     ess_status("ESS1", "POS");
	     ess_status("ESS1", "NEG");
	     ess_status("ESS2", "POS");
	     ess_status("ESS2", "NEG");
	     echo json_encode($flag);
	     ?>;
	     if(flag>0){
	       playSound();
	     }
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
