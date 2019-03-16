<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#12 BdStatus=';
print(caget_board_status(3, 12));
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

print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH0","0","TOF-D-01"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH1","1","TOF-D-02"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH2","2","TOF-D-03"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH3","3","TOF-D-04"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH4","4","TOF-D-05"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH5","5","TOF-D-06"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH6","6","TOF-D-07"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH7","7","TOF-D-08"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH8","8","TOF-D-09"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH9","9","TOF-D-10"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH10","10","TOF-D-11"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH11","11","TOF-D-12"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH12","12","TOF-D-13"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH13","13","TOF-D-14"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH14","14","TOF-D-15"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH15","15","TOF-D-16"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH16","16","TOF-D-17"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH17","17","TOF-D-18"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH18","18","TOF-D-19"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH19","19","TOF-D-20"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH20","20","TOF-D-21"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH21","21","TOF-D-22"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH22","22","TOF-D-23"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT12:CH23","23","TOF-D-24"));

echo '</table>';

?>
