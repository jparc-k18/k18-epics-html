<?php
print<<<EOF
   <big><b>&ensp;&ensp;&ensp;K1.8 Status</b></big>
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
   <li><a href="epics_channel_list.php">EPICS channel list</a></li>
   <li><a href="acc_status.php">Acc. Status</a></li>
   <li><a href="magnet.php">Magnets</a></li>
   <li><a href="separator.php">Separators</a> (<a href="separator.php?sound=on">w/alarm</a>)</li>
   <li><a href="slit.php">Beam Slits</a></li>
   <li><a href="temp.php">Air Conditions</a></li>
   <li><a href="gas.php">Gas Conditions</a></li>
   <li><a href="mppc.php">MPPC Bias Control</a></li>
   <li><a href="shs.php">Hyperon Spectrometer</a></li>
   </ul>
   <br>
   <ul class="sidemenu">
   <li> caenhv1
     <ul>
       <li><a href="caenhv1-0.php">Slot#0 (BH1)</a></li>
     </ul>
   </li>
   <li> caenhv2
     <ul>
       <li><a href="caenhv2-0.php">Slot#0 (SDC1)</a></li>
       <li><a href="caenhv2-2.php">Slot#2 (SAC)</a></li>
       <li><a href="caenhv2-6.php">Slot#6 (BC34)</a></li>
       <li><a href="caenhv2-13.php">Slot#13 (BH2)</a></li>
     </ul>
   </li>
   <li> caenhv3
     <ul>
       <li><a href="caenhv3-0.php">Slot#0 (LC)</a></li>
       <li><a href="caenhv3-2.php">Slot#2 (LC)</a></li>
       <li><a href="caenhv3-4.php">Slot#4 (LC)</a></li>
       <li><a href="caenhv3-6.php">Slot#6 (LC)</a></li>
       <li><a href="caenhv3-9.php">Slot#9 (TOF)</a></li>
       <li><a href="caenhv3-12.php">Slot#12 (TOF)</a></li>
     </ul>
   </li>
   <li> caenhv4
     <ul>
       <li><a href="caenhv4-4.php">Slot#4 (SDC23)</a></li>
     </ul>
   </li>
   <li> caenhv5
     <ul>
       <li><a href="caenhv5-0.php">Slot#0 (HypTPC)</a></li>
     </ul>
   </li>
   </ul>
EOF;
/* echo '<br/><br/>'; */
/* echo '&ensp;&ensp;&ensp;<a href="print_epics.php" target="_blank">print epics sheet</a>'; */
/* echo '<br/><br/>'; */
echo '&ensp;&ensp;&ensp;<a href="http://k18server.intra.j-parc.jp/e03">back</a>';
?>
