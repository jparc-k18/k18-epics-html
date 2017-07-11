<html>
<head>
<title>K1.8 status</title>
<link rel="stylesheet" type="text/css" href="base.css">
   <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.0/jquery.min.js"></script>
   </head>
   <body>
   <h2><b>Print Epics</b></h2>
   <PRE>
   <?php
   echo "\n";
   echo shell_exec("sh print_epics.sh");
   echo "\n";
?>
<p><a href="#" onClick="window.close();">Close</a></p>
</PRE>
</body>
</html>
