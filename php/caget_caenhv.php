<?php
function caget_caenhv_table($PV, $CH, $NAME)
{
  exec("caget -w 10 -f 1 -t $PV:V0Set", $val1, $ret1);
  exec("caget -w 10 -f 1 -t $PV:I0Set", $val2, $ret2);
  exec("caget -w 10 -f 1 -t $PV:VMon",  $val3, $ret3);
  exec("caget -w 10 -f 1 -t $PV:IMon",  $val4, $ret4);
  exec("caget -w 10 -f 1 -t $PV:Pw",    $val5, $ret5);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="10%">'.$CH.'</td>';
  $out .= '<td align="center" width="20%">'.$NAME.'</td>';
  if($ret1==0){    
    $out .= '<td align="center" width="15%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret2==0){    
    $out .= '<td align="center" width="15%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret3==0){    
    $out .= '<td align="center" width="15%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret4==0){    
    $out .= '<td align="center" width="15%">'.$val4[0].'</td>';
  }else{
    $out .= '<td align="center" width="15%">n/a</td>';
  }
  if($ret5==0){
    $val = (int)$val5[0];
    if($val==1){
      $out .= '<td align="center" bgcolor="#ff0000" width="10%">ON</td>';
    }else if($val==0){
      $out .= '<td align="center" width="10%">OFF</td>';
    }else{
      $out .= '<td align="center" width="10%">'.$val5[0].'</td>';
    }
  }else{
    $out .= '<td align="center" width="10%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}
?>