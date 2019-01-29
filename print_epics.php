<html>
<head>
<title>K1.8 status print</title>
<link rel="stylesheet" type="text/css" href="base.css">
   <script src="http://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   </head>
   <body>
   <h2><b>Print Epics</b></h2>
   <PRE>
<?php
   echo "\n";
   #echo shell_exec("sh print/pdfcrop.sh make_mppc_table.php");
   echo shell_exec("sh print_check.sh");
   echo "\n";
?>
<p><a href="#" onClick="window.close();">Close</a></p>
</PRE>
</body>
</html>
