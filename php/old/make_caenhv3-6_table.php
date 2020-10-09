<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#6 BdStatus=';
print(caget_board_status(3, 6));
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

print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH0","0","LC-D-09"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH1","1","LC-D-10"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH2","2","LC-D-11"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH3","3","LC-D-12"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH4","4","LC-D-13"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH5","5","LC-D-14"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH6","6","LC-D-15"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH7","7","LC-D-16"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH8","8","LC-D-17"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH9","9","LC-D-18"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH10","10","LC-D-19"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH11","11","LC-D-20"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH12","12","LC-D-21"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH13","13","LC-D-22"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH14","14","LC-D-23"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH15","15","LC-D-24"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH16","16","LC-D-25"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH17","17","LC-D-26"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH18","18","LC-D-27"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH19","19","LC-D-28"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH20","20","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH21","21","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH22","22","LC-U-13"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT6:CH23","23","-"));

echo '</table>';

?>
