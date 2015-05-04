<?php
// K1.8 ESS1 ---------------------------------------------------------------------------------
function caget_ess1_table($PV)
{
  exec("caget -w 10 -t ESS1:$PV:VSET", $val1, $ret1);
  exec("caget -w 10 -t ESS1:$PV:VMON", $val2, $ret2);
  exec("caget -w 10 -t ESS1:$PV:IMON", $val3, $ret3);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="31%">'.$PV.'</td>';
  if($ret1==0){    
    $out .= '<td align="center" width="23%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="23%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  if($ret3==0){    
    $out .= '<td align="center" width="23%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>K1.8 ESS1 Status</caption>';
echo '<tr>';
echo '<td align="center" width="31%">Electrode</td>';
echo '<td align="center" width="23%">VSET(kV)</td>';
echo '<td align="center" width="23%">VMON(kV)</td>';
echo '<td align="center" width="23%">IMON(μA)</td>';
echo '</tr>';

print(caget_ess1_table("POS"));
print(caget_ess1_table("NEG"));

echo '</table>';

echo '<br>';

// K1.8 ESS2 ---------------------------------------------------------------------------------
function caget_ess2_table($PV)
{
  exec("caget -w 10 -t ESS2:$PV:VSET", $val1, $ret1);
  exec("caget -w 10 -t ESS2:$PV:VMON", $val2, $ret2);
  exec("caget -w 10 -t ESS2:$PV:IMON", $val3, $ret3);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="31%">'.$PV.'</td>';
  if($ret1==0){    
    $out .= '<td align="center" width="23%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="23%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  if($ret3==0){    
    $out .= '<td align="center" width="23%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>K1.8 ESS2 Status</caption>';
echo '<tr>';
echo '<td align="center" width="31%">Electrode</td>';
echo '<td align="center" width="23%">VSET(kV)</td>';
echo '<td align="center" width="23%">VMON(kV)</td>';
echo '<td align="center" width="23%">IMON(μA)</td>';
echo '</tr>';

print(caget_ess2_table("POS"));
print(caget_ess2_table("NEG"));

echo '</table>';

?>
