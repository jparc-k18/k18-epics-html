<?php // -*- php -*-
require "putenv.php";
putenv("EPICS_CA_ADDR_LIST=192.153.109.232");

function caget_table($PV, $NAME)
{
  exec("caget -w 1 -f 2 -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table2($PV, $NAME)
{
  exec("caget -w 1 -f 1 -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){
    $out .= '<td align="center" width="50%">'.sprintf('%.1e',$val[0]).'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table3($PV, $NAME)
{
  exec("caget -w 1 -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table4($PV, $NAME)
{
  exec("caget -w 1 -f 3 -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table5($PV, $NAME)
{
  exec("caget -w 1 -s -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0){
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">Unknown</td>';
  }
  $out .= '</tr>';
  return $out;
}

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Accelerator Status</caption>';

print(caget_table5("HDSYS:OPR:MODE", "HD mode"));
print(caget_table3("HDSYS:RUN_NO", "Run number"));
print(caget_table3("HDSYS:SHOT_NO", "Shot number"));
print(caget_table("MRMON:DCCT_073_1:VAL:MRPWR", "MR Power (kW)"));
/* print(caget_table("HDSYS:MR_POWER", "MR Power (kW)")); */
print(caget_table2("HDMON:MR_P3:INTENSITY", "MR Intensity (PPP)"));
print(caget_table3("HDSYS:MR_CYCLE", "MR Operation Cycle (s)"));
print(caget_table("MRSLW:SXOPR_D2:VAL:DUTY", "SX Duty (%)"));
print(caget_table("MRSLW:SXOPR_D2:VAL:SpLen", "SX spill length (sec)"));
print(caget_table("MRSLW:SXOPR_D2:VAL:ExtEffi", "SX extraction eff. (%)"));
print(caget_table("HDMON:SYIM:POWER", "HD Power (kW)"));
print(caget_table2("HDMON:SYIM:INTENSITY", "HD Intensity (PPP)"));
print(caget_table2("HDMON:BDMPIM:INTENSITY", "HD BIntensity (PPP)"));

echo '</table>';

echo '<br>';


// beam profile ----------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Beam Profile (mm) @ T1 target</caption>';

print(caget_table4("HDRGPM:T1IN:MEAN_X", "Mean(X)"));
print(caget_table4("HDRGPM:T1IN:MEAN_Y", "Mean(Y)"));
print(caget_table4("HDRGPM:T1IN:SIGMA_X", "Sigma(X)"));
print(caget_table4("HDRGPM:T1IN:SIGMA_Y", "Sigma(Y)"));

echo '</table>';

?>
