<?php
require "caget_caenhv.php";

$maxch = 24;
$ret = exec('read-caenhv --host 192.168.30.11 --user sks --pass beamtime --type SY2527 --slot 13 --maxch '.$maxch.' --action getname');
$name = explode(" ", $ret);

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#2 Slot#13 BdStatus=';
print(caget_board_status(2, 13));
echo '<br> Mod. A1535 '.$maxch.'Ch Neg. 3.5KV 3mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

for($i=0; $i<$maxch; ++$i){
  print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH".$i,$i,$name[$i]));
}

echo '</table>';

?>
