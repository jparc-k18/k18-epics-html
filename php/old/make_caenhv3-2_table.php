<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#2 BdStatus=';
print(caget_board_status(3, 2));
echo '<br> Mod. A1733 12Ch Neg. 3KV 3mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH0","0","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH1","1","LC-U-14"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH2","2","LC-U-15"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH3","3","LC-U-16"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH4","4","LC-U-17"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH5","5","LC-U-18"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH6","6","LC-U-19"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH7","7","LC-U-20"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH8","8","LC-U-21"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH9","9","LC-U-22"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH10","10","LC-U-23"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT2:CH11","11","LC-U-24"));

echo '</table>';

?>
