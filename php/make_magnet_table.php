<?php
require "putenv.php";

// SKSD4 Fields _______________________________________________________________
function caget_field_table($PV)
{
  if($PV=="SHS"){
    exec("caget -w 0.1 -f 6 -t $PV:FLD:HALL", $val1, $ret1);
  }else{
    exec("caget -w 0.1 -f 6 -t K18MAG:$PV:FLD", $val1, $ret1);
  }
  $out  = '<tr>';
  $out .= '<td align="center" width="30%">'.$PV.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="70%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="70%">n/a</td>';
  }

  // if($PV=="KURAMA"){
  //   exec("caget -w 0.1 -f 3 -t $PV:CUR", $val2, $ret2);
  //   if($ret2==0){
  //     $out .= '<td align="center" width="20%">'.$val2[0].'</td>';
  //   }else{
  //     $out .= '<td align="center" width="20%">n/a</td>';
  //   }
  // }else{
  //   $out .= '<td align="center" width="20%"></td>';
  // }
  $out .= '</tr>';
  return $out;
}

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>S-2S and D4 Fields</caption>';
echo '<tr>';
echo '<td align="center" width="30%">Device</td>';
echo '<td align="center" width="70%">Field (T)</td>';
// echo '<td align="center" width="20%">Current (V)</td>';
echo '</tr>';

print(caget_field_table("D4"));
// print(caget_field_table("SHS"));
print(caget_field_table("S2SD1"));

echo '</table>';

echo '<br>';

putenv("EPICS_CA_ADDR_LIST=192.153.109.232");

// K18 and ALine Magnet _______________________________________________________
function caget_aline_magnet_table($PV, $NAME="none")
{
  exec("caget -w 0.1 -f 1 -t HDPS:A$PV:CSET", $val1, $ret1);
  exec("caget -w 0.1 -f 1 -t HDPS:A$PV:CMON", $val2, $ret2);
  exec("caget -w 0.1 -s -t HDPS:A$PV:POL",  $val3, $ret3);

  $out  = '<tr>';
  if($NAME=="none"){ $NAME=$PV; }
  $out .= '<td align="center" width="31%">'.$NAME.'</td>';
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

//_____________________________________________________________________________
function caget_k18_magnet_table($PV)
{
  //exec("caget -w 0.1 -f 1 -t HDPS:K18$PV:SETD_MON", $val1, $ret1);
  exec("caget -w 0.1 -f 1 -t HDPS:K18$PV:CSET", $val1, $ret1);
  exec("caget -w 0.1 -f 1 -t HDPS:K18$PV:CMON", $val2, $ret2);
  exec("caget -w 0.1 -s -t HDPS:K18$PV:POL",  $val3, $ret3);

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

//_____________________________________________________________________________
function caget_s2s_magnet_table($PV)
{
  exec("caget -w 0.1 -f 1 -t HDPS:S2S$PV:CSET", $val1, $ret1);
  exec("caget -w 0.1 -f 1 -t HDPS:S2S$PV:CMON", $val2, $ret2);
  exec("caget -w 0.1 -s -t HDPS:S2S$PV:POL",  $val3, $ret3);

  $out  = '<tr>';
  $out .= '<td align="center" width="31%">S2S'.$PV.'</td>';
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

// BLine Magnet _______________________________________________________________
function caget_bline_magnet_table($PV, $NAME="none")
{
  exec("caget -w 0.1 -f 1 -t HDPS:B$PV:CSET", $val1, $ret1);
  exec("caget -w 0.1 -f 1 -t HDPS:B$PV:CMON", $val2, $ret2);
  exec("caget -w 0.1 -s -t HDPS:B$PV:POL", $val3, $ret3);

  $out  = '<tr>';
  if($NAME=="none"){ $NAME=$PV; }
  $out .= '<td align="center" width="31%">'.$NAME.'</td>';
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

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>ALine, BLine, and K1.8 Magnets </caption>';
echo '<tr>';
echo '<td align="center" width="31%">Device</td>';
echo '<td align="center" width="23%">CSET(A)</td>';
echo '<td align="center" width="23%">CMON(A)</td>';
echo '<td align="center" width="23%">POL</td>';
echo '</tr>';

print(caget_bline_magnet_table("SM1","BLine-SM1"));
print(caget_aline_magnet_table("K18D1","K1.8D1"));
print(caget_aline_magnet_table("K11D1","K1.1D1"));
print(caget_aline_magnet_table("H18"));

print(caget_k18_magnet_table("Q1"));
print(caget_k18_magnet_table("Q2"));
print(caget_k18_magnet_table("D2"));
print(caget_k18_magnet_table("Q3"));
print(caget_k18_magnet_table("O1"));
print(caget_k18_magnet_table("Q4"));
print(caget_k18_magnet_table("S1"));
print(caget_k18_magnet_table("CM1"));
print(caget_k18_magnet_table("CM2"));
print(caget_k18_magnet_table("S2"));
print(caget_k18_magnet_table("Q5"));
print(caget_k18_magnet_table("Q6"));
print(caget_k18_magnet_table("D3"));
print(caget_k18_magnet_table("Q7"));
print(caget_k18_magnet_table("O2"));
print(caget_k18_magnet_table("S3"));
print(caget_k18_magnet_table("CM3"));
print(caget_k18_magnet_table("CM4"));
print(caget_k18_magnet_table("S4"));
print(caget_k18_magnet_table("Q8"));
print(caget_k18_magnet_table("O3"));
print(caget_k18_magnet_table("Q9"));
print(caget_k18_magnet_table("Q10"));
print(caget_k18_magnet_table("Q11"));
print(caget_k18_magnet_table("D4"));
print(caget_k18_magnet_table("D4S"));
print(caget_k18_magnet_table("Q12"));
print(caget_k18_magnet_table("Q13"));
print(caget_s2s_magnet_table("Q1"));
print(caget_s2s_magnet_table("Q2"));
print(caget_s2s_magnet_table("D1"));

echo '</table>';

?>
