<?php
function get_state($PV)
{
  exec("caget -w 1 -t $PV", $val, $ret);
  if($ret==0 && $val[0]==0){
    return 'OFF';
  }else if($ret==0 && $val[0]==1){
    return 'ON';
  }else if($ret==0 && $val[0]==2){
    return 'ON?';
  }else{
    return 'UNKNOWN';
  }
}

function caget_mppc($PV)
{
  exec("caget -w 1 -f 1 -t $PV", $val, $ret);
  if($ret==0 && $val[0]==-999.9){
    return "n/a";
  }else{
    return $val[0];
  }
}

function caget_mppc_table($NAME, $IP)
{
  $out .= '<table border="1" width="600" cellspacing="0" cellpadding="0" align="top">';
  $out .= '<caption>MPPC Bias Control<br>'.$NAME.' ( '.$IP.' ) Pw=';
  $state = get_state("MPPC:$NAME:BOARD");
  if($state == "ON"){
    $out .= '<font color="red">';
  }else{
    $out .= '<font>';
  }
  $out .= $state.'</font></caption>';
  $out .= '<tr>';
  $out .= '<td align="center" width="10%">CH</td>';
  $out .= '<td align="center" width="10%">Power</td>';
  $out .= '<td align="center" width="20%">VSet(V)</td>';
  $out .= '<td align="center" width="20%">VMon(V)</td>';
  $out .= '<td align="center" width="20%">IMon(uA)</td>';
  $out .= '<td align="center" width="20%">Temp.(°C)</td>';
  $out .= '</tr>';
  for($i = 0; $i<=7; $i++){
    $out .= '<tr>';
    $out .= '<td align="center" width="10%">'.$i.'</td>';
    $state = get_state("MPPC:$NAME:CH$i:STAT");
    if($state == "ON"){
      $out .= '<td align="center" bgcolor="red" width="10%">'.$state.'</td>';
    }else if($state == "ON?"){
      $out .= '<td align="center" bgcolor="yellow" width="10%">'.$state.'</td>';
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

// MPPC Bias Control ------------------------------------------------------------------
print(caget_mppc_table("SFT", "192.168.30.80"));
print(caget_mppc_table("CFT", "192.168.30.82"));

?>
