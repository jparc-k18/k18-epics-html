<?php
function caget_gas_table($NAME, $PV)
{
  $ret=1;

  if($PV !="") exec("caget -w 1 -f 1 -t $PV", $val, $ret);

  $subval = split(" ",$val[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="31%">'.$NAME.'</td>';
  if($ret==0){
    $out .= '<td align="center" width="69%">'.$subval[0].'</td>';
  }else{
    $out .= '<td align="center" width="69%">n/a</td>';
  }

  $out .= '</tr>';
  return $out;
}

//BGO Temp.------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Gas Conditions</caption>';
echo '<tr>';
echo '<td align="center" width="31%">Name</td>';
echo '<td align="center" width="69%">Differential Pressure [Pa]</td>';
echo '</tr>';
print(caget_gas_table("SDC2", "GAS:SDC2:DIFP"));
print(caget_gas_table("SDC3", "GAS:SDC3:DIFP"));
echo '</table>';

?>
