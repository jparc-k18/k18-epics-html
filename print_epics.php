<!DOCTYPE html>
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
   echo shell_exec("sh print_check.sh 2>&1");
   echo "\n";
?>
<p><a href="#" onClick="window.close();">Close</a></p>
</PRE>
</body>
</html>
