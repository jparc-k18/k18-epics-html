<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#5 Slot#0 BdStatus=';
print(caget_board_status(1, 0));
echo '<br> Mod. A1526 6Ch Neg. 15KV 1mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE5:SLOT0:CH0","0","Cathode"));
print(caget_caenhv_table("CAENHV:CRATE5:SLOT0:CH1","1","GEM"));
print(caget_caenhv_table("CAENHV:CRATE5:SLOT0:CH2","2","Gate0"));
print(caget_caenhv_table("CAENHV:CRATE5:SLOT0:CH3","3","Gate+"));
print(caget_caenhv_table("CAENHV:CRATE5:SLOT0:CH4","4","Gate-"));
print(caget_caenhv_table("CAENHV:CRATE5:SLOT0:CH5","5","Field"));

echo '</table>';

?>
