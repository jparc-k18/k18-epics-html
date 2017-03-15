<?php
function caget_air_table_tr700w($NAME, $PV1, $PV2)
{
  $ret1=1;
  $ret2=1;

  if($PV1 !="") exec("caget -w 10 -f 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 10 -f 1 -t $PV2", $val2, $ret2);
  
  $subval1 = split(" ",$val1[0]);
  $subval2 = split(" ",$val2[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="40%">'.$NAME.'</td>';
  if($ret1==0){    
    $out .= '<td align="center" width="20%">'.$subval1[1].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="20%">'.$subval2[1].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret1==0 && $ret2==0){
    $ews = $subval2[1]*0.01*exp(17.502*$subval1[1]/(240.9+$subval1[1]));
    $dp  = (240.9*log($ews))/(17.5-log($ews));
    $out .= '<td align="center" width="20%">'.sprintf('%0.1f',$dp).'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  
  $out .= '</tr>';
  return $out;
}

//Air Conditions------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Air Conditions</caption>';
echo '<tr>';
echo '<td align="center" width="40%">Position</td>';
echo '<td align="center" width="20%">Temp.(°C)</td>';
echo '<td align="center" width="20%">Humi.(%)</td>';
echo '<td align="center" width="20%">Dew point temp.(°C)</td>';
echo '</tr>';
print(caget_air_table_tr700w("BFT Tent", "AIR:BFT_TENT:TEMP", "AIR:BFT_TENT:HUMI"));
print(caget_air_table_tr700w("BH2 Tent", "AIR:BH2_TENT:TEMP", "AIR:BH2_TENT:HUMI"));
print(caget_air_table_tr700w("KURAMA Tent", "AIR:KURAMA_TENT:TEMP", "AIR:KURAMA_TENT:HUMI"));
//print(caget_air_table_tr700w("CH (MPPC Board)", "AIR:CH:TEMP", "AIR:CH:HUMI"));
//print(caget_air_table_tr700w("Emulsion Mover", "AIR:EM:TEMP", "AIR:EM:HUMI"));
echo '</table>';

?>
