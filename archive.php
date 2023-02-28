<!DOCTYPE html>
<html>
  <head>
    <title>K1.8 EPICS Archive</title>
    <link rel="stylesheet" type="text/css" href="body.css">
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://root.cern/js/latest/scripts/JSRootCore.min.js?gui&io&onload=createGUI" type="text/javascript"></script>
    <script type="text/javascript">
      function createGUI()
      {
	  var filename = "";
      };
    </script>
  </head>
  <body>
<?php
 $path = "archive/";
 $dh = opendir($path); // dir handle
 while(($file_list[] = readdir($dh)) !== false);
 closedir($dh);
 rsort($file_list);
 foreach($file_list as $file){
   if($file != "." && $file != ".." && $file != "" ){
     $files = $files.$file.";";
   }
 }
 echo '<div id="simpleGUI" path="'.$path.'" files="'.$files.'">';
 echo 'loading scripts ...';
 echo '</div>';
?>
  </body>
</html>
