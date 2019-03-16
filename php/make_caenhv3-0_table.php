<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#0 BdStatus=';
print(caget_board_status(3, 0));
echo '<br> Mod. A1733 12Ch Neg. 4KV 2mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH0","0","LC-U-01"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH1","1","LC-U-02"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH2","2","LC-U-03"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH3","3","LC-U-04"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH4","4","LC-U-05"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH5","5","LC-U-06"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH6","6","LC-U-07"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH7","7","LC-U-08"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH8","8","LC-U-09"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH9","9","LC-U-10"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH10","10","LC-U-11"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT0:CH11","11","LC-U-12"));

echo '</table>';

?>
