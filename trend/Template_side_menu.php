<?php
print<<<EOF
   <big><b>&ensp;&ensp;&ensp;K1.8 Epics trend list</b></big>
   <br>
   <br>
   <big id="RealtimeClockArea">&ensp;&ensp;&ensp;Last Update:<br>&ensp;</big>
   <script type="text/javascript">
   function set2fig(num){
     var ret;
     if( num < 10 ) { ret = "0" + num; }
     else { ret = num; }
     return ret;
   }
   function showClock(){
     var nowTime = new Date();
     var nowYear = nowTime.getFullYear();
     var nowMonth = set2fig( nowTime.getMonth()+1 );
     var nowDate = set2fig( nowTime.getDate() );
     var nowHour = set2fig( nowTime.getHours() );
     var nowMin = set2fig( nowTime.getMinutes() );
     var nowSec = set2fig( nowTime.getSeconds() );
     var msg = "&ensp;&ensp;&ensp;Last Update:<br>" + "&ensp;&ensp;&ensp;" + nowYear+"/"+nowMonth+"/"+nowDate+" "+nowHour + ":" + nowMin + ":" + nowSec;
     document.getElementById("RealtimeClockArea").innerHTML = msg;
   }
   </script>
   <br>
   <br>
   <ul class="sidemenu">
     <!-- <li><a href="Template.php">Template</a></li> -->
   </ul>
     &ensp;&ensp;&ensp;<a href="..">back</a>
EOF;
  // &ensp;&ensp;&ensp;<a href="javascript::void(0)" onclick="window.history.back()">back</a>
?>
