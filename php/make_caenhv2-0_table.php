<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#2 Slot#0 BdStatus=';
print(caget_board_status(2, 0));
echo '<br> Mod. A1832 12Ch Neg. 6KV 200uA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH0","0","SDC1-1"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH1","1","SDC1-2"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH2","2","SDC1-3"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH3","3","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH4","4","SDC1-S"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH5","5","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH6","6","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH7","7","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH8","8","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH9","9","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH10","10","BC3-XP"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT0:CH11","11","BC3-XC"));

echo '</table>';

?>
