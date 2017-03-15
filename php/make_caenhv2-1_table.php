<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#2 Slot#1 <br> Mod. A1832 12Ch Neg. 6KV 200uA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH0","0","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH1","1","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH2","2","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH3","3","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH4","4","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH5","5","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH6","6","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH7","7","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH8","8","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH9","9","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH10","10","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT1:CH11","11","-"));

echo '</table>';

?>
