<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#2 Slot#13 BdStatus=';
print(caget_board_status(2, 13));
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

print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH0","0","BH2-1U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH1","1","BH2-2U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH2","2","BH2-3U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH3","3","BH2-4U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH4","4","BH2-5U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH5","5","BH2-6U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH6","6","BH2-7U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH7","7","BH2-8U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH8","8","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH9","9","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH10","10","BH2-1D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH11","11","BH2-2D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH12","12","BH2-3D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH13","13","BH2-4D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH14","14","BH2-5D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH15","15","BH2-6D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH16","16","BH2-7D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH17","17","BH2-8D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH18","18","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH19","19","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH20","20","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH21","21","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH22","22","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT13:CH23","23","-"));

echo '</table>';

?>
