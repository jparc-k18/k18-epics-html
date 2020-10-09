<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#4 Slot#3 <br> Mod. A1535 24Ch Neg. 3.5KV 3mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH0","0","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH1","1","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH2","2","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH3","3","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH4","4","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH5","5","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH6","6","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH7","7","TOF-U-04"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH8","8","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH9","9","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH10","10","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH11","11","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH12","12","TOF-U-01"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH13","13","TOF-U-02"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH14","14","TOF-U-21"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH15","15","TOF-U-22"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH16","16","TOF-U-23"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH17","17","TOF-U-24"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH18","18","TOF-D-01"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH19","19","TOF-D-02"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH20","20","TOF-D-21"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH21","21","TOF-D-22"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH22","22","TOF-D-23"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT3:CH23","23","TOF-D-24"));

echo '</table>';

?>
