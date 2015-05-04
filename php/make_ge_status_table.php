<?php
function caget_ge_table($PV)
{
  exec("caget -w 10 -f 1 -t HBJ:$PV:HV",         $val1, $ret1);
  exec("caget -w 10 -f 1 -t HBJ:$PV:TEMP",        $val2, $ret2);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="30%">'.$PV.'</td>';
  if($ret1==0){    
    $out .= '<td align="center" width="40%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="40%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="30%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="30%">n/a</td>';
  }

  $out .= '</tr>';
  return $out;
}

echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Ge Status</caption>';
echo '<tr>';
echo '<td align="center" width="30%">Slot</td>';
echo '<td align="center" width="40%">High Voltage [V]</td>';
echo '<td align="center" width="30%">Temp. [K]</td>';
echo '</tr>';

for($i=0;$i<32;$i++){
  if($i==0){ echo '<tr><td align="center" colspan="5">northern units</td></tr>'; }
  if($i==16){ echo '<tr><td align="center" colspan="5">southern units</td></tr>'; }
  $id = sprintf("%02d",$i+1);
  print(caget_ge_table("GE$id"));
}

echo '</table>';
?>
