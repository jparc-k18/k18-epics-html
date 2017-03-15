<html>
<head>
<title>K1.8 status</title>
<link rel="stylesheet" type="text/css" href="body.css">
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.0/jquery.min.js"></script>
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
     url: 'php/make_acc_status_table.php',
     success: function(html){
     document.getElementById("content").innerHTML = html;
     showClock();
     },
     error: function(){
     document.getElementById("content").innerHTML = 'ERROR!!';
     }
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
