<!DOCTYPE html>
<?php // -*- php -*-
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
   <ul class="sidemenu">
   <li><a href="epics_channel_list.php">EPICS channel list</a></li>
   <li><a href="acc_status.php">Acc. Status</a></li>
   <li><a href="pps_status.php">PPS Status</a></li>
   <li><a href="magnet.php">Magnets</a></li>
   <li><a href="separator.php">Separators</a> (<a href="separator.php?sound=on">w/alarm</a>)</li>
   <li><a href="slit.php">Beam Slits</a></li>
   <li><a href="air.php">Air Conditions</a></li>
   <li><a href="gas.php">Gas Conditions</a></li>
   <li><a href="mppc.php">MPPC Bias Control</a></li>
   <li><a href="v895.php">V895 and PMX</a></li>
   <li><a href="daq.php">Trigger</a></li>
   <!-- <li><a href="shs.php">Hyperon Spectrometer</a></li> -->
   </ul>
   <ul class="sidemenu">
   <li> caenhv1
     <ul>
       <!-- <li><a href="caenhv.php?board=Mod. A1733&desc=Neg. 4KV 2mA&host=192.168.30.10&type=SY2527&crate=1&slot=3&maxch=12">Slot#3 (RC)</a></li> -->
       <li><a href="caenhv.php?board=Mod. A1733&desc=Neg. 3KV 3mA&host=192.168.30.10&type=SY2527&crate=1&slot=4&maxch=12">Slot#4 (SAC)</a></li>
       <li><a href="caenhv.php?board=Mod. A1536D&desc=Pos. 3KV 1mA&host=192.168.30.10&type=SY2527&crate=1&slot=5&maxch=12">Slot#5 (SAC)</a></li>
     </ul>
   </li>
   <li> caenhv2
     <ul>
       <li><a href="caenhv.php?board=Mod. A1832&desc=Neg. 6KV 200uA&host=192.168.30.11&type=SY2527&crate=2&slot=0&maxch=12">Slot#0 (SDC2)</a></li>
       <li><a href="caenhv.php?board=Mod. A1535&desc=Pos. 3.5KV 3mA&host=192.168.30.11&type=SY2527&crate=2&slot=2&maxch=24">Slot#2 (BAC)</a></li>
       <li><a href="caenhv.php?board=Mod. A1832&desc=Neg. 6KV 200uA&host=192.168.30.11&type=SY2527&crate=2&slot=6&maxch=12">Slot#6 (BC34)</a></li>
       <li><a href="caenhv.php?board=Mod. A1733&desc=Neg. 4KV   2mA&host=192.168.30.11&type=SY2527&crate=2&slot=10&maxch=12">Slot#10 (SDC1)</a></li>
       <li><a href="caenhv.php?board=Mod. A7435S&desc=Neg. 3.5KV 3.5mA&host=192.168.30.11&type=SY2527&crate=2&slot=14&maxch=24">Slot#14 (E75BAC)</a></li>
     <!-- <li><a href="caenhv.php?board=Mod. A1535&desc=Neg. 3.5KV 3mA&host=192.168.30.11&type=SY2527&crate=2&slot=13&maxch=24">Slot#13 (BH2)</a></li> -->
     </ul>
   </li>
   <li> caenhv3
     <ul>
       <li><a href="caenhv.php?board=Mod. A7435S&desc=Neg. 3.5KV 3.5mA&host=192.168.30.12&type=SY1527&crate=3&slot=2&maxch=24">Slot#2 (TOF-U)</a></li>
       <li><a href="caenhv.php?board=Mod. A1535&desc=Neg. 3.5KV 3mA&host=192.168.30.12&type=SY1527&crate=3&slot=6&maxch=24">Slot#6 (TOF-D)</a></li>
       <li><a href="caenhv.php?board=Mod. A1535&desc=Neg. 3.5KV 3mA&host=192.168.30.12&type=SY1527&crate=3&slot=9&maxch=24">Slot#9 (WC-U)</a></li>
       <li><a href="caenhv.php?board=Mod. A7435S&desc=Neg. 3.5KV 3.5mA&host=192.168.30.12&type=SY1527&crate=3&slot=13&maxch=24">Slot#13 (WC-D)</a></li>
     </ul>
   </li>
   <li> caenhv4
     <ul>
       <li><a href="caenhv.php?board=Mod. A7030D&desc=Neg. 3KV 1mA&host=192.168.30.92&type=SY2527&crate=4&slot=0&maxch=12">Slot#0 (SDC345)</a></li>
     </ul>
   </li>

   <!-- <li> caenhv5 -->
   <!--   <ul> -->
   <!--     <li><a href="caenhv.php?board=Mod. A1536D&desc=Pos. 3KV 1mA&host=192.168.30.15&type=SY5527&crate=5&slot=0&maxch=12">Slot#0 (E90SAC)</a></li> -->
   <!--     <li><a href="caenhv.php?board=Mod. A1733&desc=Neg. 3KV 3mA&host=192.168.30.15&type=SY5527&crate=5&slot=3&maxch=12">Slot#0 (E72T1/T2)</a></li> -->
   <!--   </ul> -->
   <!-- </li> -->
     <!-- <li><a href="archive.php">Archive</a></li> -->
   </ul>
EOF;
echo '<br/><br/>';
echo '&ensp;&ensp;&ensp;<a href="print_epics.php" target="_blank">print epics sheet</a>';
echo '<br/><br/>';
echo '&ensp;&ensp;&ensp;<a href="http://k18server2.intra.j-parc.jp/">back</a>';
?>
