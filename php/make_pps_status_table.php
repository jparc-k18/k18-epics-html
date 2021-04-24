<?php // -*- php -*-
require "putenv.php";
putenv("EPICS_CA_ADDR_LIST=192.153.109.232");

function caget_table($PV, $NAME)
{
  exec("caget -w 1 -f 3 -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0){
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table2($PV, $NAME)
{
  exec("caget -w 1 -f 3 -t $PV", $val, $ret);

  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0){
    $out .= '<td align="center" width="50%">'.sprintf('%.0f',$val[0]).'</td>';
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
echo '<caption>PPS Status</caption>';

print(caget_table("HDPPS:K18:CNTR1_1S", "K1.8 Shot (k)"));
print(caget_table2("HDPPS:K18:CNTR1_INTG_HR", "K1.8 Intensity Integral (%)"));
print(caget_table("HDPPS:K18BR:CNTR1_1S", "K1.8BR Shot (k)"));
print(caget_table2("HDPPS:K18BR:CNTR1_INTG_HR", "K1.8BR Intensity Integral (%)"));
echo '</table>';
echo '<br>';
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Radiation Level</caption>';
print(caget_table("RADHD:ORG0201G:VAL:LEVEL", "ORG0201G (&mu;Sv/h)"));
print(caget_table("RADHD:ORG0201N:VAL:LEVEL", "ORG0201N (&mu;Sv/h)"));
print(caget_table("RADHD:ORG0202G:VAL:LEVEL", "ORG0202G (&mu;Sv/h)"));
print(caget_table("RADHD:ORG0202N:VAL:LEVEL", "ORG0202N (&mu;Sv/h)"));
echo '</table>';
?>
