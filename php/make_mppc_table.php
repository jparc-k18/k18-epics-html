<?php // -*- php -*-
require "putenv.php";

function get_state($PV)
{
  exec("caget -w 1 -t $PV", $val, $ret);
  if($ret==0 && $val[0]==0){
    return 'OFF';
  }else if($ret==0 && $val[0]==1){
    return 'ON';
  }else if(($ret==0 && $val[0]==2) || ($ret==0 && $val[0]==-1)){
    return 'NOUPDATE';
  }else{
    return 'UNKNOWN';
  }
}

function caget_mppc($PV)
{
  exec("caget -w 1 -f 2 -t $PV", $val, $ret);
  if($ret==0 && $val[0]==-999.9){
    return "n/a";
  }else{
    return $val[0];
  }
}

function caget_mppc_table($NAME, $IP, $DEVICE, $N)
{
  $out .= '<table border="1" width="700" cellspacing="0" cellpadding="0" align="top">';
  $out .= '<caption>MPPC Bias Control<br>'.$NAME.' ( '.$IP.' ) Pw=';
  $bdstate = get_state("MPPC:$NAME:BOARD");
  if($bdstate == "ON"){
    $out .= '<font color="red">';
  }else{
    $out .= '<font>';
  }
  $out .= $bdstate.'</font></caption>';
  $out .= '<tr>';
  $out .= '<td align="center" width="10%">CH</td>';
  $out .= '<td align="center" width="20%">Device</td>';
  $out .= '<td align="center" width="10%">Power</td>';
  $out .= '<td align="center" width="15%">VSet(V)</td>';
  $out .= '<td align="center" width="15%">VMon(V)</td>';
  $out .= '<td align="center" width="15%">IMon(&mu;A)</td>';
  $out .= '<td align="center" width="15%">Temp.(°C)</td>';
  $out .= '</tr>';
  for($i = 0; $i<$N; $i++){
    $out .= '<tr>';
    $out .= '<td align="center" width="10%">'.$i.'</td>';
    $out .= '<td align="center" width="20%">'.$DEVICE[$i].'</td>';
    $state = get_state("MPPC:$NAME:CH$i:STAT");
    if($state == "ON"){
      $out .= '<td align="center" bgcolor="red" width="10%">'.$state.'</td>';
      if($state == "NOUPDATE"){
        $out .= '<td align="center" bgcolor="yellow" width="10%">'.$state.'</td>';
      }
    }else if($state == "UNKOWN"){
      $out .= '<td align="center" bgcolor="gray" width="10%">'.$state.'</td>';
    }else{
      $out .= '<td align="center" width="10%">'.$state.'</td>';
    }
    $out .= '<td align="center" width="10%">'.caget_mppc("MPPC:$NAME:CH$i:VSET").'</td>';
    $out .= '<td align="center" width="10%">'.caget_mppc("MPPC:$NAME:CH$i:VMON").'</td>';
    $out .= '<td align="center" width="10%">'.caget_mppc("MPPC:$NAME:CH$i:IMON").'</td>';
    $out .= '<td align="center" width="10%">'.caget_mppc("MPPC:$NAME:CH$i:TEMP").'</td>';
    $out .= '</tr>';
  }
  $out .= '</table>';
  $out .= '<br>';
  $out .= '<br>';
  return $out;
}

function caget_mppc_kikusui_table($NAME, $N)
{
  $out .= '<table border="1" width="700" cellspacing="0" cellpadding="0" align="top">';
  $out .= '<caption>MPPC Bias Control<br>' .$NAME. '</caption>';
  $out .= '<tr>';
  $out .= '<td align="center" width="10%">CH</td>';
  $out .= '<td align="center" width="15%">Device</td>';
  $out .= '<td align="center" width="15%">Power</td>';
  $out .= '<td align="center" width="20%">VSet(V)</td>';
  $out .= '<td align="center" width="20%">VMon(V)</td>';
  $out .= '<td align="center" width="20%">IMon(mA)</td>';
  $out .= '</tr>';
  for($i = 1; $i<=$N; $i++){
    $out .= '<tr>';
    $out .= '<td align="center" width="10%">'.$i.'</td>';
    $out .= '<td align="center" width="15%">'  .$NAME.'-HV' .$i. '</td>';
    $state = get_state("MPPC:$NAME:CH$i:STAT");
    if($state == "ON"){
      $out .= '<td align="center" bgcolor="red" width="15%">'.$state.'</td>';
      if($state == "NOUPDATE"){
	$out .= '<td align="center" bgcolor="yellow" width="15%">'.$state.'</td>';
      }
    }else if($state == "UNKOWN"){
      $out .= '<td align="center" bgcolor="gray" width="15%">'.$state.'</td>';
    }else{
      $out .= '<td align="center" width="10%">'.$state.'</td>';
    }
    $out .= '<td align="center" width="20%">'.caget_mppc("MPPC:$NAME:CH$i:VSET").'</td>';
    $out .= '<td align="center" width="20%">'.caget_mppc("MPPC:$NAME:CH$i:VMON").'</td>';
    $out .= '<td align="center" width="20%">'.caget_mppc("MPPC:$NAME:CH$i:IMON").'</td>';
    $out .= '</tr>';
  }
  $out .= '</table>';
  $out .= '<br>';
   $out .= '<br>';
  return $out;
  }

// MPPC Bias Control ------------------------------------------------------------------
print(caget_mppc_table("BFT", "192.168.30.81",
		       array("BFT-U", "BFT-D"), 2));
print(caget_mppc_kikusui_table("AFT", 4));
 /* print(caget_mppc_table("SFT", "192.168.30.80",
/* 		       array("SFT-X", "SFT-UV", "PiID", "SCH 01-32", */
/* 			     "SCH 33-64", "FHT1-UD", "FHT2-U", "FHT2-D"), 8)); */
/* print(caget_mppc_table("CFT", "192.168.30.82", */
/* 		       array("CFT-PHI1", "CFT-U1", "CFT-PHI2", "CFT-V2", */
/* 			     "CFT-PHI3", "CFT-U3", "CFT-PHI4", "CFT-V4"), 8)); */

?>
