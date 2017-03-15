<?php
function caget_ifhv_table()
{
  exec("caget -w 10 -f 1 -t SLIT:IFH:LEFT", $val1, $ret1);
  exec("caget -w 10 -f 1 -t SLIT:IFH:RIGHT", $val2, $ret2);
  exec("caget -w 10 -f 1 -t SLIT:IFV:UPPER", $val3, $ret3);
  exec("caget -w 10 -f 1 -t SLIT:IFV:LOWER", $val4, $ret4);
  
  $out  = '<tr>';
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
  if($ret3==0){    
    $out .= '<td align="center" width="25%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  if($ret4==0){    
    $out .= '<td align="center" width="25%">'.$val4[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_mom_table()
{
  exec("caget -w 10 -f 1 -t SLIT:MOM:LEFT", $val1, $ret1);
  exec("caget -w 10 -f 1 -t SLIT:MOM:RIGHT", $val2, $ret2);
 
  $out  = '<tr>';
  if($ret1==0){    
    $out .= '<td align="center" width="50%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="50%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_mass_table()
{
  exec("caget -w 10 -f 2 -t SLIT:MASS1:UPPER", $val1, $ret1);
  exec("caget -w 10 -f 2 -t SLIT:MASS1:LOWER", $val2, $ret2);
  exec("caget -w 10 -f 2 -t SLIT:MASS2:UPPER", $val3, $ret3);
  exec("caget -w 10 -f 2 -t SLIT:MASS2:LOWER", $val4, $ret4);
  
  $out  = '<tr>';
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
  if($ret3==0){    
    $out .= '<td align="center" width="25%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  if($ret4==0){    
    $out .= '<td align="center" width="25%">'.$val4[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}


// IFH & IFV ---------------------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Intermediate Focus Slits</caption>';
echo '<tr>';
echo '<td align="center" colspan="2">IFH</td>';
echo '<td align="center" colspan="2">IFV</td>';
echo '</tr>';
echo '<tr>';
echo '<td align="center" width="25%">LEFT (mm)</td>';
echo '<td align="center" width="25%">RIGHT (mm)</td>';
echo '<td align="center" width="25%">UPPER (mm)</td>';
echo '<td align="center" width="25%">LOWER (mm)</td>';
echo '</tr>';
print(caget_ifhv_table());
echo '</table>';

echo '<br>';

// Mom ---------------------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Momentum Slits</caption>';
echo '<tr>';
echo '<td align="center" width="25%">LEFT (mm)</td>';
echo '<td align="center" width="25%">RIGHT (mm)</td>';
echo '</tr>';
print(caget_mom_table());
echo '</table>';

echo '<br>';

// Mass ---------------------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Mass Slits</caption>';
echo '<tr>';
echo '<td align="center" colspan="2">MS1</td>';
echo '<td align="center" colspan="2">MS2</td>';
echo '</tr>';
echo '<tr>';
echo '<td align="center" width="25%">UPPER (mm)</td>';
echo '<td align="center" width="25%">LOWER (mm)</td>';
echo '<td align="center" width="25%">UPPER (mm)</td>';
echo '<td align="center" width="25%">LOWER (mm)</td>';
echo '</tr>';
print(caget_mass_table());
echo '</table>';


?>
