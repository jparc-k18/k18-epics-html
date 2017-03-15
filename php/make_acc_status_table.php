<?php
function caget_table($PV, $NAME)
{
  exec("caget -w 10 -f 2 -t $PV", $val, $ret);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){    
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table2($PV, $NAME)
{
  exec("caget -w 10 -f 1 -t $PV", $val, $ret);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){    
    $out .= '<td align="center" width="50%">'.sprintf('%.1e',$val[0]).'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table3($PV, $NAME)
{
  exec("caget -w 10 -t $PV", $val, $ret);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){    
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_table4($PV, $NAME)
{
  exec("caget -w 10 -f 3 -t $PV", $val, $ret);
  
  $out  = '<tr>';
  $out .= '<td align="center" width="50%">'.$NAME.'</td>';
  if($ret==0 && $val[0]!=-9999){    
    $out .= '<td align="center" width="50%">'.$val[0].'</td>';
  }else{
    $out .= '<td align="center" width="50%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>Accelerator Status</caption>';

print(caget_table3("ACC:RUN_NUMBER", "Run number"));
print(caget_table("ACC:MR:POWER", "MR Power (kW)"));
print(caget_table2("ACC:MR:INTENSITY", "MR Intensity (PPP)"));
print(caget_table("ACC:SX:DUTY", "SX Duty (%)"));
print(caget_table("ACC:SX:SPILL_LENGTH", "SX spill length (sec)"));
print(caget_table("ACC:SX:EXTRACTION_EFFICIENCY", "SX extraction eff. (%)"));
print(caget_table("ACC:HD:POWER", "HD Power (kW)"));
print(caget_table2("ACC:HD:INTENSITY", "HD Intensity (PPP)"));

echo '</table>';

echo '<br>';


// beam profile ----------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Beam Profile (mm) @ T1 target</caption>';

print(caget_table4("ACC:HD:T1_MEAN_X", "Mean(X)"));
print(caget_table4("ACC:HD:T1_MEAN_Y", "Mean(Y)"));
print(caget_table4("ACC:HD:T1_SIGMA_X", "Sigma(X)"));
print(caget_table4("ACC:HD:T1_SIGMA_Y", "Sigma(Y)"));

echo '</table>';

?>
