<?php // -*- php -*-
require "putenv.php";

function caget($PV, $f=0)
{
  $ret=1;
  if($PV !="") exec("caget -w 1 -f $f -t $PV", $val, $ret);
  if($ret==0) return $val[0];
  else        return 'n/a';
}

//_____________________________________________________________________________
function caget_daq_table($NAME, $PV1)
{
  $out  = '<tr>';
  $out .= '<td align="center" width="30%">'.$NAME.'</td>';
  $out .= '<td align="center" width="70%">'.caget($PV1).'</td>';
  $out .= '</tr>';
  return $out;
}

//_____________________________________________________________________________
function caget_trigger_table()
{
  $ret=1;
  exec("/misc/subdata/HUL_Trigger/script/display.py -n /misc/subdata/HUL_Trigger/last.log", $val, $ret);
  $out  = '<tr>';
  $out .= '<td align="center" width="30%">Param</td>';
  if($ret==0){
    $out .= '<td colspan="3" align="center" width="70%">'.$val[0].'</td>';
  }else{
    $out .= '<td colspan="3" align="center" width="70%">n/a</td>';
  }
  $out .= '</tr>';

  // TOF
  $tof0108 = explode("\t", explode(" ", $val[2])[2])[1];
  $tof0916 = explode("\t", explode(" ", $val[3])[2])[1];
  $tof1724 = explode("\t", explode(" ", $val[4])[2])[1];
  $out .= '<tr>';
  $out .= '<td align="center" width="30%">TOF Selector</td>';
  $out .= '<td colspan="3" align="center" width="70%">'.$tof1724.$tof0916.$tof0108.'</td>';
  $out .= '</tr>';

  // TRIG A-F
  for($i=6; $i<=17; ++$i){
    $array = explode(" ", str_replace("  ", " ", str_replace("\t", " ", str_replace("      ", " ", $val[$i]))));
    $out .= '<tr>';
    if($i%2==0){
      $out .= '<td rowspan="2" align="center" width="30%">'.$array[0].'</td>';
      $on = -1;
    }
    if($i%2==0){
      if($array[1] == "ON"){
	$on = 1;
	$out .= '<td align="center" width="20%" style="font-weight: bold; color: green;">'.$array[1].'</td>';
      }
      if($array[1] == "OFF"){
	$on = 0;
	$out .= '<td align="center" width="20%" style="color: gray;">'.$array[1].'</td>';
      }
    }else{
      if($on == 1)
	$out .= '<td colspan="3" align="center" width="70%">'.$array[1].'</td>';
      else
	$out .= '<td colspan="3" align="center" width="70%" style="color: gray;">'.$array[1].'</td>';
      continue;
    }
    if($on == 1)
      $out .= '<td align="center" width="28%">'.$array[2].'</td>';
    else
      $out .= '<td align="center" width="28%" style="color: gray;">'.$array[2].'</td>';
    if($on == 1)
      $out .= '<td align="center" width="22%">spill '.$array[3].'</td>';
    else
      $out .= '<td align="center" width="22%" style="color: gray;">spill '.$array[3].'</td>';
    $out .= '</tr>';
  }

  // Clock
  $array = explode(" ",
		   str_replace("  ", " ",
			       str_replace("       ", " ",
					   str_replace("\t", " ", str_replace("       ", " ", $val[19])))));
  $out .= '<tr>';
  $out .= '<td align="center" width="30%">'.$array[0].'</td>';
  if($array[1] == "ON"){
    $out .= '<td align="center" width="20%" style="font-weight: bold; color: green;">'.$array[1].'</td>';
    $out .= '<td align="center" width="28%">'.$array[2].'</td>';
    $out .= '<td align="center" width="22%">spill '.$array[3].'</td>';
  }else{
    $out .= '<td align="center" width="20%" style="color: gray;">'.$array[1].'</td>';
    $out .= '<td align="center" width="28%" style="color: gray;">'.$array[2].'</td>';
    $out .= '<td align="center" width="22%" style="color: gray;">spill '.$array[3].'</td>';
  }
  $out .= '</tr>';

  // Rserve2
  $array = explode(" ",
		   str_replace("       ", " ",
			       str_replace("\t", " ",
					   str_replace("        ", " ", $val[20]))));
  $out .= '<tr>';
  $out .= '<td align="center" width="30%">'.$array[0].'</td>';
  if($array[1] == "ON"){
    $out .= '<td align="center" width="20%" style="font-weight: bold; color: green;">'.$array[1].'</td>';
    $out .= '<td align="center" width="28%">'.$array[2].'</td>';
    $out .= '<td align="center" width="22%">spill '.$array[3].'</td>';
  }else{
    $out .= '<td align="center" width="20%" style="color: gray;">'.$array[1].'</td>';
    $out .= '<td align="center" width="28%" style="color: gray;">'.$array[2].'</td>';
    $out .= '<td align="center" width="22%" style="color: gray;">spill '.$array[3].'</td>';
  }
  $out .= '</tr>';

  return $out;
}

// DAQ _______________________________________________________________
/* echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">'; */
/* echo '<caption><br>DAQ status</caption>'; */
/* print(caget_daq_table("Run Number", "HDDAQ:RUN_NUMBER")); */
/* print(caget_daq_table("Event Number", "HDDAQ:EVENT_NUMBER")); */
/* print(caget_daq_table("Unix Time", "HDDAQ:UNIX_TIME")); */
/* print(caget_daq_table("Spill Time", "HDDAQ:SPILL_TIME")); */
/* echo '</table>'; */

/* echo '<br>'; */

// Trigger _______________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Trigger status</caption>';
print(caget_trigger_table());
echo '</table>';

?>
