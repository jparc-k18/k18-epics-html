<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#1 Slot#0 BdStatus=';
print(caget_board_status(1, 0));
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

print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH0","0","BH1-1U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH1","1","BH1-1D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH2","2","BH1-2U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH3","3","BH1-2D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH4","4","BH1-3U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH5","5","BH1-3D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH6","6","BH1-4U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH7","7","BH1-4D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH8","8","BH1-5U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH9","9","BH1-5D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH10","10","BH1-6U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH11","11","BH1-6D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH12","12","BH1-7U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH13","13","BH1-7D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH14","14","BH1-8U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH15","15","BH1-8D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH16","16","BH1-9U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH17","17","BH1-9D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH18","18","BH1-10U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH19","19","BH1-10D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH20","20","BH1-11U"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH21","21","BH1-11D"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH22","22","-"));
print(caget_caenhv_table("CAENHV:CRATE1:SLOT0:CH23","23","-"));

echo '</table>';

?>
