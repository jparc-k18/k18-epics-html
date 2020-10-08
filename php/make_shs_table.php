<?php // -*- php -*-
require "putenv.php";

// SHS Magnet Fields __________________________________________________________
function caget_logger_table($NAME, $PV)
{
  $out = '<td align="center" width="25%">'.$NAME.'</td>';

  exec("caget -w 1 -t $PV", $val1, $ret1);
  if(strpos($PV,"CC10") !== false){
    $p1 = sprintf('%.2e', pow(10, 2*($val1[0] - 6.5)));
  }else{
    $p1 = $val1[0];
  }

  if($ret1==0){
    $out .= '<td align="center" width="25%">'.$p1.'</td>';
  }else{
    $out .= '<td align="center" width="25%">n/a</td>';
  }
  return $out;
}

function caget_cooling_table($NAME, $LABEL)
{
  if(strpos($NAME,"TSD") !== false){
    $prec = 1;
  }
  else if(strpos($NAME,"TCC") !== false){
    $prec = 1;
  }
  else{
    $prec = 2;
  }
  exec("caget -w 1 -f $prec -t SHS:CLG:$NAME", $val1, $ret1);
  $out = '<tr><td align="center" width="16%">'.$NAME.'</td>';
  $out .= '<td align="center" width="55%">'.$LABEL.'</td>';
  $out .= '<td align="center" witch="30%">';
  if($ret1==0){
    $out .= $val1[0];
  }else{
    $out .= "Unknown";
  }
  $out .= '</td></tr>';
  return $out;
}

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>SHS Magnet Field Info.</caption>';
echo '<tr>';
echo '<td align="center" colspan="2">Field (T)</td>';
echo '</tr>';
echo '<tr>';
print(caget_logger_table("SHS Field", "SHS:FLD:HALL"));
echo '</tr>';
echo '</table>';
echo '<br>';

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>SHS Magnet Logger Info.</caption>';
echo '<tr>';
echo '<td align="center" colspan="2">CC10 (Pa)</td>';
echo '<td align="center" colspan="2">Temp. (°C)</td>';
echo '</tr>';
echo '<tr>';
print(caget_logger_table("Middle", "SHS:CC10:MID"));
print(caget_logger_table("Coil", "SHS:COIL:TEMP"));
echo '</tr>';
echo '<tr>';
print(caget_logger_table("Magnet", "SHS:CC10:MAG"));
print(caget_logger_table("Room", "SHS:ROOM:TEMP"));
echo '</tr>';
echo '</table>';

echo '<br>';

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>SHS Magnet Cooling Info.</caption>';
echo '<tr>';
echo '<td align="center" colspan="3">Cernox thermo. (K)</td>';
echo '</tr>';
print(caget_cooling_table("TCX01", "Upper Coil bobbin"));
print(caget_cooling_table("TCX02", "Bottom Coil bobbin"));
print(caget_cooling_table("TCX03", "HTS_2nd (+)_U cernox"));
print(caget_cooling_table("TCX04", "HTS_2nd (-)_B cernox"));
print(caget_cooling_table("TCX05", "Cold head #1 2nd stage"));
print(caget_cooling_table("TCX06", "Cold head #2 2nd stage"));
print(caget_cooling_table("TCX07", "Cold head #1 1st stage"));
print(caget_cooling_table("TCX08", "Cold head #2 1st stage"));
echo '<tr>';
echo '<td align="center" colspan="3">Silicon diode thermo. (K)</td>';
print(caget_cooling_table("TSD09", "Thermal shield bottom plate"));
print(caget_cooling_table("TSD10", "Thermal shield outside Silicon"));
print(caget_cooling_table("TSD11", "HTS_1st (+)_U Silicon diodes"));
print(caget_cooling_table("TSD12", "HTS_1st (-)_B Silicon diodes"));
echo '</tr>';
echo '<tr>';
echo '<td align="center" colspan="3">Thermocouple (K)</td>';
print(caget_cooling_table("TCC13", "Thermal shield top plate RH"));
print(caget_cooling_table("TCC14", "Thermal shield inside RH"));
print(caget_cooling_table("TCC15", "Thermal shield outside RH"));
print(caget_cooling_table("TCC16", "Thermal shield bottom plate RH"));
print(caget_cooling_table("TCC17", "Thermal shield top plate LH"));
print(caget_cooling_table("TCC18", "Thermal shield inside LH"));
print(caget_cooling_table("TCC19", "Thermal shield outside LH"));
print(caget_cooling_table("TCC20", "Thermal shield bottom plate LH"));
echo '</tr>';
echo '<tr>';
echo '<td align="center" colspan="3">Power (A)</td>';
print(caget_cooling_table("CI_PS", "Power supply electric current"));
echo '</tr>';
echo '</table>';

?>
