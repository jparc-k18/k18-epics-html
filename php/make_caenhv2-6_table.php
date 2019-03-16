<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#2 Slot#6 BdStatus=';
print(caget_board_status(2, 6));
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

print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH0","0","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH1","1","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH2","2","BC3-VP"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH3","3","BC3-VC"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH4","4","BC3-UP"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH5","5","BC3-UC"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH6","6","BC4-XP"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH7","7","BC4-XC"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH8","8","BC4-VP"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH9","9","BC4-VC"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH10","10","BC4-UP"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT6:CH11","11","BC4-UC"));

echo '</table>';

?>
