<?php

//_____________________________________________________________________________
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

//_____________________________________________________________________________
function caget_flow_table($NAME, $PV1, $PV2, $PV3)
{
  $ret1=1;
  $ret2=1;
  $ret3=1;
  if($PV1 !="") exec("caget -w 1 -f 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -f 1 -t $PV2", $val2, $ret2);
  if($PV3 !="") exec("caget -w 1 -f 1 -t $PV3", $val3, $ret3);

  $subval1 = split(" ",$val1[0]);
  $subval2 = split(" ",$val2[0]);
  $subval3 = split(" ",$val3[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="20%">'.$NAME.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="24%">'.$subval1[0].'</td>';
  }else{
    $out .= '<td align="center" width="24%">n/a</td>';
  }
  if($ret2==0){
    $out .= '<td align="center" width="24%">'.$subval2[0].'</td>';
  }else{
    $out .= '<td align="center" width="24%">n/a</td>';
  }
  if($ret3==0){
    $status = ((int)$subval3[0]>>2)&1;
    if($status==0){
      $out .= '<td align="center" width="16%">OFF</td>';
    }else if($status==1){
      $out .= '<td align="center" width="16%"><font color="green">OK</font></td>';
    }
    $valve = ((int)$subval3[0]&3);
    if($valve==0){
      $out .= '<td align="center" width="16%">Close</td>';
    }else if($valve==1){
      $out .= '<td align="center" width="16%"><font color="green">Controlled</font></td>';
    }else if($valve==2){
      $out .= '<td align="center" width="16%"><font color="red">Open</font></td>';
    }
  }else{
    $out .= '<td align="center" width="16%">n/a</td>';
    $out .= '<td align="center" width="16%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

// GAS Pressure _______________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Gas Conditions</caption>';
echo '<tr>';
echo '<td align="center" width="31%">Name</td>';
echo '<td align="center" width="69%">Differential Pressure [Pa]</td>';
echo '</tr>';
print(caget_gas_table("SDC2", "GAS:SDC2:DIFP"));
print(caget_gas_table("SDC3", "GAS:SDC3:DIFP"));
echo '</table>';

echo '<br>';

// Mass Flow Controller  ______________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Mass Flow Controller</caption>';
echo '<tr>';
echo '<td align="center" width="20%">Name</td>';
echo '<td align="center" width="24%">FSet [cc/min]</td>';
echo '<td align="center" width="24%">FMon [cc/min]</td>';
echo '<td align="center" width="16%">Status</td>';
echo '<td align="center" width="16%">Valve</td>';
echo '</tr>';
print(caget_flow_table("TPC", "GAS:TPC:FSET", "GAS:TPC:FMON", "GAS:TPC:STAT"));
echo '</table>';

?>
