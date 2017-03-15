<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#3 <br> Mod. A1535 24Ch Pos. 3.5KV 3mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH0","0","###DEAD###"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH1","1","BAC1-2"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH2","2","BAC2-1"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH3","3","BAC2-2"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH4","4","PVAC1"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH5","5","PVAC2"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH6","6","PVAC3"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH7","7","PVAC4"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH8","8","FAC1"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH9","9","FAC2"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH10","10","FAC3"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH11","11","FAC4"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH12","12","FAC5"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH13","13","FAC6"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH14","14","SAC1-1"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH15","15","SAC1-2"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH16","16","SAC1-3"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH17","17","SAC1-4"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH18","18","SAC1-5"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH19","19","BAC1-1"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH20","20","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH21","21","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH22","22","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT3:CH23","23","-"));

echo '</table>';

?>
