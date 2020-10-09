<?php
require "caget_caenhv.php";

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#4 Slot#2 BdStatus=';
print(caget_board_status(4, 2));
echo '<br> Mod. A1536D 12Ch Neg. 3KV 1mA</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(uA)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(uA)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH0","0","SDC2-X"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH1","1","SDC2-Y"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH2","2","SDC2-S"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH3","3","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH4","4","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH5","5","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH6","6","-"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH7","7","SDC3-X1"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH8","8","SDC3-X2"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH9","9","SDC3-Y1"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH10","10","SDC3-Y2"));
print(caget_caenhv_table("CAENHV:CRATE4:SLOT2:CH11","11","SDC3-S"));

echo '</table>';

?>
