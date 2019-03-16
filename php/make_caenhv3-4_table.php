<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#4 BdStatus=';
print(caget_board_status(3, 4));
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

print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH0","0","LC-U-25"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH1","1","LC-U-26"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH2","2","LC-U-27"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH3","3","LC-U-28"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH4","4","LC-D-01"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH5","5","LC-D-02"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH6","6","LC-D-03"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH7","7","LC-D-04"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH8","8","LC-D-05"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH9","9","LC-D-06"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH10","10","LC-D-07"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT4:CH11","11","LC-D-08"));

echo '</table>';

?>
