<?php
print<<<EOF
   <big><b>&ensp;&ensp;&ensp;K1.8 Status</b></big>
   <br>
   <br>
   <big id="RealtimeClockArea">&ensp;&ensp;&ensp;Loading...</big>
   <script type="text/javascript">
   function set2fig(num) {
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
   //setTimeout("showClock()",500);
   }
   //showClock();
   </script>
   <br>
   <br>
   <ul class="sidemenu">
   <li><a href="epics_channel_list.php">EPICS channel list</a></li>
   <li><a href="magnet.php">Magnets</a></li>
   <li><a href="separator.php">Separators</a></li>
   <li><a href="ge_water.php">HBJ Water/Air</a></li>
   <li><a href="ge_status.php">Ge Status</a></li>
   <li><a href="pwo_coolant.php">PWO Coolant</a></li>
   </ul>
EOF;
?>