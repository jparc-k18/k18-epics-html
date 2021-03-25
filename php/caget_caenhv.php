<?php // -*- php -*-
require "putenv.php";

function caget_board_status($CRATE, $SLOT)
{
  exec("caget -w 1 -f 1 -t CAENHV:CRATE$CRATE:SLOT$SLOT:BdStatus", $val, $ret);
  $status = (int)$val[0];
  if($ret!=0){
    $out = '<font color="red">IocMissing</font>';
  }else if($status==0){
    $out = '<font color="green">OK</font>';
  }else if($status==-9999){
    $out = '<font color="red">ConnectionFail</font>';
  }else if($status>>0 & 1){
    $out = '<font color="red">PowerFail</font>';
  }else if($status>>1 & 1){
    $out = '<font color="red">FirmwareError</font>';
  }else if($status>>2 & 1){
    $out = '<font color="red">CalibErrorHV</font>';
  }else if($status>>3 & 1){
    $out = '<font color="red">CalibErrorTemp</font>';
  }else if($status>>4 & 1){
    $out = '<font color="red">UnderTemp</font>';
  }else if($status>>5 & 1){
    $out = '<font color="red">OverTemp</font>';
  }else{
    $out = '<font color="red">Unknown</font>';
  }
  return $out;
}

function caget_caenhv_table($PV, $CH, $NAME)
{
  $caget = "caget -w 1 -f 1 -t";
  exec($caget." $PV:V0Set",  $val1, $ret1);
  exec($caget." $PV:I0Set",  $val2, $ret2);
  exec($caget." $PV:VMon",   $val3, $ret3);
  exec($caget." $PV:IMon",   $val4, $ret4);
  /* exec($caget." $PV:Pw",     $val5, $ret5); */
  exec($caget." $PV:Status", $val5, $ret5);

  $out  = '<tr>';
  $out .= '<td align="center" width="10%">'.$CH.'</td>';
  $out .= '<td align="center" width="20%">'.$NAME.'</td>';
  if($ret1==0 && $val1[0]>=-1 && $val1[0]<1e5){
    $out .= '<td align="center" width="15%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret2==0 && $val2[0]>=-1 && $val2[0]<1e4){
    $out .= '<td align="center" width="15%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret3==0 && $val3[0]>=-1 && $val3[0]<1e5){
    $out .= '<td align="center" width="15%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret4==0 && $val4[0]>=-1 && $val4[0]<1e4){
    $out .= '<td align="center" width="15%">'.$val4[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret5==0 && $val5[0]!=-9999){
    $val = (int)$val5[0];
    $on   = $val>>0 & 1;
    $ramping_up    = $val>> 1 & 1;
    $ramping_down  = $val>> 2 & 1;
    $over_current  = $val>> 3 & 1;
    $over_voltage  = $val>> 4 & 1;
    $under_voltage = $val>> 5 & 1;
    $ext_trip      = $val>> 6 & 1;
    $max_v         = $val>> 7 & 1;
    $ext_disable   = $val>> 8 & 1;
    $int_trip      = $val>> 9 & 1;
    $unplugged     = $val>>10 & 1;
    /* $reserved      = $val>>11 & 1; */
    $ov_prot       = $val>>12 & 1;
    $pw_fail       = $val>>13 & 1;
    $temp_err      = $val>>14 & 1;
    if($val==1){
      $out .= '<td align="center" bgcolor="red" width="10%">ON</td>';
    }else if($val==0){
      $out .= '<td align="center" width="10%">OFF</td>';
    }else if($ramping_up==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">RUp</td>';
    }else if($ramping_down==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">RDown</td>';
    }else if($over_current==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">OvCurr</td>';
    }else if($over_voltage==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">OvVolt</td>';
    }else if($under_voltage==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">UndVolt</td>';
    }else if($ext_trip==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">ExtTrip</td>';
    }else if($max_v==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">MaxV</td>';
    }else if($ext_disable==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">ExtDis</td>';
    }else if($int_trip==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">IntTrip</td>';
    }else if($unplugged==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">Unplugged</td>';
    }else if($ov_prot==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">OvProt</td>';
    }else if($pw_fail==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">Fail</td>';
    }else if($temp_err==1){
      $out .= '<td align="center" bgcolor="yellow" width="10%">TempErr</td>';
    }else{
      $out .= '<td align="center" width="10%">n/a</td>';
    }
  }else{
    $out .= '<td align="center" width="10%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}
?>