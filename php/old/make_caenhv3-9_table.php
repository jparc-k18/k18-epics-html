<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#9 BdStatus=';
print(caget_board_status(3, 9));
echo '<br> Mod. A1535 24Ch Neg. 3.5KV 3mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH0","0","TOF-U-01"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH1","1","TOF-U-02"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH2","2","TOF-U-03"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH3","3","TOF-U-04"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH4","4","TOF-U-05"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH5","5","TOF-U-06"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH6","6","TOF-U-07"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH7","7","TOF-U-08"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH8","8","TOF-U-09"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH9","9","TOF-U-10"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH10","10","TOF-U-11"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH11","11","TOF-U-12"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH12","12","TOF-U-13"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH13","13","TOF-U-14"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH14","14","TOF-U-15"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH15","15","TOF-U-16"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH16","16","TOF-U-17"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH17","17","TOF-U-18"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH18","18","TOF-U-19"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH19","19","TOF-U-20"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH20","20","TOF-U-21"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH21","21","TOF-U-22"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH22","22","TOF-U-23"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT9:CH23","23","TOF-U-24"));

echo '</table>';

?>
