<?php // -*- php -*-
require "putenv.php";

function caget_air_table_tr700w($NAME, $PV1, $PV2)
{
  $ret1=1;
  $ret2=1;

  if($PV1 !="") exec("caget -w 1 -f 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -f 1 -t $PV2", $val2, $ret2);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);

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

function caget_air_table_tr72nw($NAME, $PV1, $PV2)
{
  $ret1=1;
  $ret2=1;

  if($PV1 !="") exec("caget -w 1 -f 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -f 1 -t $PV2", $val2, $ret2);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="40%">'.$NAME.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="20%">'.$subval1[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret2==0){
    $out .= '<td align="center" width="20%">'.$subval2[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret1==0 && $ret2==0){
    $ews = $subval2[0]*0.01*exp(17.502*$subval1[0]/(240.9+$subval1[0]));
    $dp  = (240.9*log($ews))/(17.5-log($ews));
    $out .= '<td align="center" width="20%">'.sprintf('%0.1f',$dp).'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }

  $out .= '</tr>';
  return $out;
}

function caget_air_table_tr72nw_socket($NAME, $PV1, $PV2)
{
  $ret1=1;
  $ret2=1;

  if($PV1 !="") exec("caget -w 1 -f 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -f 1 -t $PV2", $val2, $ret2);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);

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

function caget_bh2($NAME, $PV)
{
  $ret=1;
  if($PV !="") exec("caget -w 1 -f 1 -t $PV", $val, $ret);
  $subval = explode(" ",$val[0]);
  $out  = '<tr>';
  $out .= '<td align="center" width="240">'.$NAME.'</td>';
  if($ret==0){
    $out .= '<td align="center" width="120">'.$subval[0].'</td>';
  }else{
    $out .= '<td align="center" width="120">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_air_table_gl840($NAME, $PV)
{
  $ret=1;

  if($PV !="") exec("caget -w 1 -f 1 -t $PV", $val, $ret);

  $subval = explode(" ",$val[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="40%">'.$NAME.'</td>';
  if($ret==0){
    if($subval[0]<0.){
      $out .= '<td align="center" width="20%">BURNOUT</td>';
    }else{
      $out .= '<td align="center" width="20%">'.$subval[0].'</td>';
    }
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }

  $out .= '</tr>';
  return $out;
}

// Air Conditions _____________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Air Conditions</caption>';
echo '<tr>';
echo '<td align="center" width="40%">Position</td>';
echo '<td align="center" width="20%">Temp.(°C)</td>';
echo '<td align="center" width="20%">Humi.(%)</td>';
echo '<td align="center" width="20%">Dew point temp.(°C)</td>';
echo '</tr>';
print(caget_air_table_tr700w("BFT Tent", "AIR:BFT_TENT:TEMP", "AIR:BFT_TENT:HUMI"));
//print(caget_air_table_tr700w("BH2 Tent", "AIR:BH2_RACK:TEMP", "AIR:BH2_RACK:HUMI"));
print(caget_air_table_tr700w("HBXX frame", "AIR:BH2_RACK:TEMP", "AIR:BH2_RACK:HUMI"));
print(caget_air_table_tr72nw_socket("Trigger Rack", "AIR:TRG_RACK:TEMP", "AIR:TRG_RACK:HUMI"));
print(caget_air_table_tr700w("WC Up", "AIR:WCU:TEMP", "AIR:WCU:HUMI"));
print(caget_air_table_tr700w("WC Down", "AIR:WCD:TEMP", "AIR:WCD:HUMI"));
echo '</table>';

echo '<br>';

// // AFT Conditions _____________________________________________________________
// echo '<table border="1" width="360" cellspacing="0" cellpadding="0" align="left">';
// echo '<caption><br>AFT MPPC Conditions</caption>';
// echo '<tr>';
// echo '<td align="center" width="240">Position</td>';
// echo '<td align="center" width="120">Temp.(°C)</td>';
// echo '</tr>';
// print(caget_bh2("X-U1", "AFT:X_U1:TEMP"));
// print(caget_bh2("X-U2", "AFT:X_U2:TEMP"));
// print(caget_bh2("Y-U", "AFT:Y_U:TEMP"));
// print(caget_bh2("Y-D", "AFT:Y_D:TEMP"));
// print(caget_bh2("X-D1", "AFT:X_D1:TEMP"));
// print(caget_bh2("X-D2", "AFT:X_D2:TEMP"));
// print(caget_bh2("AIR", "AFT:AIR:TEMP"));
// echo '</table>';


//BGO Temp.------------------------------------------------------------------
/* echo '<table border="1" width="360" cellspacing="0" cellpadding="0" align="left">'; */
/* echo '<caption><br>BGO Temp.</caption>'; */
/* echo '<tr>'; */
/* echo '<td align="center" width="66%">Position</td>'; */
/* echo '<td align="center" width="34%">Temp.(°C)</td>'; */
/* echo '</tr>'; */
/* print(caget_air_table_gl840("BGO CH01",  "BGO:CH1")); */
/* print(caget_air_table_gl840("BGO CH02",  "BGO:CH2")); */
/* print(caget_air_table_gl840("BGO CH03",  "BGO:CH3")); */
/* print(caget_air_table_gl840("BGO CH04",  "BGO:CH4")); */
/* print(caget_air_table_gl840("BGO CH05",  "BGO:CH5")); */
/* print(caget_air_table_gl840("BGO CH06",  "BGO:CH6")); */
/* print(caget_air_table_gl840("BGO CH07",  "BGO:CH7")); */
/* print(caget_air_table_gl840("BGO CH08",  "BGO:CH8")); */
/* print(caget_air_table_gl840("BGO CH09",  "BGO:CH9")); */
/* print(caget_air_table_gl840("BGO CH10", "BGO:CH10")); */
/* print(caget_air_table_gl840("BGO CH11", "BGO:CH11")); */
/* print(caget_air_table_gl840("BGO CH12", "BGO:CH12")); */
/* print(caget_air_table_gl840("BGO CH13", "BGO:CH13")); */
/* print(caget_air_table_gl840("BGO CH14", "BGO:CH14")); */
/* print(caget_air_table_gl840("BGO CH15", "BGO:CH15")); */
/* print(caget_air_table_gl840("BGO CH16", "BGO:CH16")); */
/* print(caget_air_table_gl840("BGO CH17", "BGO:CH17")); */
/* print(caget_air_table_gl840("BGO CH18", "BGO:CH18")); */
/* print(caget_air_table_gl840("BGO CH19", "BGO:CH19")); */
/* print(caget_air_table_gl840("BGO CH20", "BGO:CH20")); */
/* echo '</table>'; */

?>
