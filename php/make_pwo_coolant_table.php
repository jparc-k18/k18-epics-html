<?php
function caget_pwo_coolant_table($PV)
{
  exec("caget -w 10 -t HBJ:$PV:IN", $val1, $ret1);
  exec("caget -w 10 -t HBJ:$PV:OUT", $val2, $ret2);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$PV.'</td>';
  if($ret1==0){    
    $out .= '<td align="center" width="25%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="25%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>PWO Coolant Temperature (°C)</caption>';
echo '<tr>';
echo '<td align="center" width="50%">Device</td>';
echo '<td align="center" width="25%">IN</td>';
echo '<td align="center" width="25%">OUT</td>';
echo '</tr>';

for($i=0;$i<22;$i++){
  if($i==0){ echo '<tr><td align="center" colspan="3">northern units</td></tr>'; }
  if($i==11){ echo '<tr><td align="center" colspan="3">southern units</td></tr>'; }
  $id = sprintf("%02d",$i+1);
  print(caget_pwo_coolant_table("PBOX$id"));
}

echo '</table>';
?>
