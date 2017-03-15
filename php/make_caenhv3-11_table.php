<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#3 Slot#11 <br> Mod. A1535 24Ch Neg. 3.5KV 3mA</caption>';
echo '<tr>';
echo '<td align="1center" width="10%">Ch</td>';
echo '<td align="1center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH0","0","BH2-1"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH1","1","BH2-2"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH2","2","BH2-3"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH3","3","BH2-4"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH4","4","BH2-5"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH5","5","BMW"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH6","6","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH7","7","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH8","8","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH9","9","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH10","10","E07BH2-1U"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH11","11","E07BH2-1D"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH12","12","E07BH2-2U"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH13","13","E07BH2-2D"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH14","14","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH15","15","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH16","16","reference"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH17","17","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH18","18","-"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH19","19","KIC-U"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH20","20","KIC-D"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH21","21","KIC-L"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH22","22","KIC-R"));
print(caget_caenhv_table("CAENHV:CRATE3:SLOT11:CH23","23","finger"));

echo '</table>';

?>
