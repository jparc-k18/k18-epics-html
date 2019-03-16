<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#2 Slot#2 BdStatus=';
print(caget_board_status(2, 2));
echo '<br> Mod. A1535 24Ch Pos. 3.5KV 3mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH0","0","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH1","1","SAC1-U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH2","2","SAC1-D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH3","3","SAC2-U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH4","4","SAC2-D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH5","5","SAC3-U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH6","6","SAC3-D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH7","7","SAC4-U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH8","8","SAC4-D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH9","9","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH10","10","SAC5-D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH11","11","SAC6-U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH12","12","SAC6-D"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH13","13","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH14","14","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH15","15","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH16","16","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH17","17","SAC5-U"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH18","18","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH19","19","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH20","20","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH21","21","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH22","22","-"));
print(caget_caenhv_table("CAENHV:CRATE2:SLOT2:CH23","23","-"));

echo '</table>';

?>
