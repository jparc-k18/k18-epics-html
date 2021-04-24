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

//Air Conditions---------------------------------------------------------------
//putenv("EPICS_CA_ADDR_LIST=\"192.168.30.255 192.153.109.232\"");

$pv = "ALH:SHOT_NO";
/* $pv = "GAS:TPC:DIFP"; */
exec("EPICS_CA_ADDR_LIST=192.153.109.232 caget -w 1 -t $pv", $val, $ret);
echo("test ".$val[0]." ".$ret."<br>");
echo("test ".$val[0]." ".$ret."<br>");

?>
