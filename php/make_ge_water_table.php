<?php
//Ge Water Temperature ---------------------------------------------------------------------
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Ge Water Temperature (°C)</caption>';
echo '<tr>';
echo '<td align="center" width="50%">Device</td>';
echo '<td align="center" width="25%">IN</td>';
echo '<td align="center" width="25%">OUT</td>';
echo '</tr>';

exec("caget -w 10 -t HBJ:NORTH_GE_WATER:IN", $val1, $ret1);
exec("caget -w 10 -t HBJ:NORTH_GE_WATER:OUT", $val2, $ret2);
exec("caget -w 10 -t HBJ:SOUTH_GE_WATER:IN", $val3, $ret3);
exec("caget -w 10 -t HBJ:SOUTH_GE_WATER:OUT", $val4, $ret4);
exec("caget -w 10 -t HBJ:GE_WATER:INLET", $val13, $ret13);
exec("caget -w 10 -t HBJ:GE_WATER:OUTLET", $val12, $ret12);

echo '<tr>';
echo '<td align="center" width="50%">Manifold1 (North)</td>';
if($ret1==0){
  echo '<td align="center" width="25%">'.$val1[0].'</td>';
}else{
  echo '<td align="center" width="25%">n/a</td>';
}
if($ret2==0){
  echo '<td align="center" width="25%">'.$val2[0].'</td>';
}else{
  echo '<td align="center" width="25%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">Manifold2 (South)</td>';
if($ret3==0){
  echo '<td align="center" width="25%">'.$val3[0].'</td>';
}else{
  echo '<td align="center" width="25%">n/a</td>';
}
if($ret4==0){
  echo '<td align="center" width="25%">'.$val4[0].'</td>';
}else{
  echo '<td align="center" width="25%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">Inlet line</td>';
$ret13=1;
if($ret13==0){
  echo '<td align="center" colspan="2">'.$val13[0].'</td>';
}else{
  echo '<td align="center" colspan="2"%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">Outlet line</td>';
if($ret12==0){
  if($val12[0]>18){
    echo '<td align="center" bgcolor="#ff0000" colspan="2">'.$val12[0].'</td>';
  }else{
    echo '<td align="center" colspan="2">'.$val12[0].'</td>';
  }
}else{
  echo '<td align="center" colspan="2"%">n/a</td>';
}
echo '</tr>';

echo '</table>';

echo '<br>';

//HBJ Air Temperature ---------------------------------------------------------------------
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>HBJ Air Temperature (°C)</caption>';
echo '<tr>';
echo '<td align="center" width="50%">Device</td>';
echo '<td align="center" width="50%"> &nbsp;  </td>';
echo '</tr>';

exec("caget -w 10 -t HBJ:AIR1", $val5, $ret5);
exec("caget -w 10 -t HBJ:AIR2", $val6, $ret6);
exec("caget -w 10 -t HBJ:AIR3", $val7, $ret7);
exec("caget -w 10 -t HBJ:AIR4", $val8, $ret8);

echo '<tr>';
echo '<td align="center" width="50%">Air1</td>';
if($ret5==0){
  echo '<td align="center" width="50%">'.$val5[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">Air2</td>';
if($ret6==0){
  echo '<td align="center" width="50%">'.$val6[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">Air3</td>';
if($ret7==0){
  echo '<td align="center" width="50%">'.$val7[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">Air4</td>';
if($ret8==0){
  echo '<td align="center" width="50%">'.$val8[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '</table>';

echo '<br>';

//HBJ Air Humidity ---------------------------------------------------------------------
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>HBJ Air Humidity (%)</caption>';
echo '<tr>';
echo '<td align="center" width="50%">Device</td>';
echo '<td align="center" width="50%"> &nbsp;  </td>';
echo '</tr>';

exec("caget -w 10 -f 1 -t HBJ:HUMIDITY1", $val9, $ret9);
exec("caget -w 10 -f 1 -t HBJ:HUMIDITY2", $val10, $ret10);
exec("caget -w 10 -f 1 -t HBJ:HUMIDITY3", $val11, $ret11);

echo '<tr>';
echo '<td align="center" width="50%">HUMIDITY1</td>';
if($ret9==0){
  echo '<td align="center" width="50%">'.$val9[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">HUMIDITY2</td>';
if($ret10==0){
  echo '<td align="center" width="50%">'.$val10[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '<tr>';
echo '<td align="center" width="50%">HUMIDITY3</td>';
if($ret11==0){
  echo '<td align="center" width="50%">'.$val11[0].'</td>';
}else{
  echo '<td align="center" width="50%">n/a</td>';
}
echo '</tr>';

echo '</table>';

echo '<br>';

//BFT Air Humidity ---------------------------------------------------------------------
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>TENT status</caption>';
echo '<tr>';
echo '<td align="center" width="50%">Position</td>';
echo '<td align="center" width="25%">Temp.(°C)</td>';
echo '<td align="center" width="25%">Humi.(%)</td>';
echo '</tr>';

exec("caget -c -w 10 -f 1 -t TENT:BFT:TEMP", $val20, $ret20);
exec("caget -c -w 10 -f 1 -t TENT:BFT:HUMI", $val21, $ret21);


echo '<tr>';
echo '<td align="center" width="50%">BFT Tent</td>';
if($ret20==0){
  echo '<td align="center" width="25%">'.$val20[0].'</td>';
}else{
  echo '<td align="center" width="25%">n/a</td>';
}
if($ret21==0){
  echo '<td align="center" width="25%">'.$val21[0].'</td>';
}else{
  echo '<td align="center" width="25%">n/a</td>';
}
echo '</tr>';

echo '</table>';
?>
