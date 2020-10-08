<?php
require "putenv.php";

function caget_zrrx45_table($PV, $CH, $NAME)
{
  $ret1=1;
  exec("caget -w 1 -f 1 -t $PV", $val1, $ret1);
  $out  = '<tr>';
  $out .= '<td align="center" width="25%">'.$CH.'</td>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="25%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

//PWO Coolant---------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>PWO Coolant Temperature (°C)</caption>';
echo '<tr>';
echo '<td align="center" width="25%">Ch</td>';
echo '<td align="center" width="50%">Position</td>';
echo '<td align="center" width="25%">Temp.(°C)</td>';
echo '</tr>';

print(caget_zrrx45_table("ZRRX45:CH1", "1", "Chiller Supply"));
print(caget_zrrx45_table("ZRRX45:CH2", "2", "Chiller Return"));
print(caget_zrrx45_table("ZRRX45:CH3", "3", "PWO Case 1"));
print(caget_zrrx45_table("ZRRX45:CH4", "4", "PWO Case 2"));
print(caget_zrrx45_table("ZRRX45:CH5", "5", "PWO Case 3"));
//print(caget_zrrx45_table("ZRRX45:CH6", "6", "-"));
//print(caget_zrrx45_table("ZRRX45:CH7", "7", "-"));
//print(caget_zrrx45_table("ZRRX45:CH8", "8", "-"));
//print(caget_zrrx45_table("ZRRX45:CH9", "9", "-"));
print(caget_zrrx45_table("ZRRX45:CH10", "10", "Ambient Air"));
//print(caget_zrrx45_table("ZRRX45:CH11", "11", "-"));
//print(caget_zrrx45_table("ZRRX45:CH12", "12", "-"));
//print(caget_zrrx45_table("ZRRX45:CH13", "13", "-"));
//print(caget_zrrx45_table("ZRRX45:CH14", "14", "-"));
//print(caget_zrrx45_table("ZRRX45:CH15", "15", "-"));
//print(caget_zrrx45_table("ZRRX45:CH16", "16", "-"));
//print(caget_zrrx45_table("ZRRX45:CH17", "17", "-"));
//print(caget_zrrx45_table("ZRRX45:CH18", "18", "-"));
//print(caget_zrrx45_table("ZRRX45:CH19", "19", "-"));
//print(caget_zrrx45_table("ZRRX45:CH20", "20", "-"));

echo '</table>';

?>
