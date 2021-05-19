<?php // -*- php -*-
require "putenv.php";

//_____________________________________________________________________________
function caget_gas_table($NAME, $PV1, $PV2)
{
  $ret1=1;
  $ret2=1;

  if($PV1 !="") exec("caget -w 1 -f 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -f 1 -t $PV2", $val2, $ret2);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="16%">'.$NAME.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="42%">'.$subval1[0].'</td>';
  }else{
    $out .= '<td align="center" width="42%">n/a</td>';
  }
  if($ret2==0){
    $out .= '<td align="center" width="42%">'.$subval2[0].'</td>';
  }else{
    $out .= '<td align="center" width="42%">n/a</td>';
  }

  $out .= '</tr>';
  return $out;
}

//_____________________________________________________________________________
function caget_flow_status($PV)
{
  $out = '<caption><br>Mass Flow Controller  Status=';
  $ret=1;
  if($PV !="") exec("caget -w 1 -t $PV", $val, $ret);
  $subval = explode(" ",$val[0]);
  if($ret==0 and $subval[0]>=0){
    $status = ((int)$subval[0]>>2)&1;
    if($status==0){
      $out .= 'OFF';
    }else if($status==1){
      $out .= '<font color="green">OK</font>';
    }
    $out .= ' Valve=';
    $valve = ((int)$subval[0]&3);
    if($valve==0){
      $out .= 'Close';
    }else if($valve==1){
      $out .= '<font color="green">Controlled</font>';
    }else if($valve==2){
      $out .= '<font color="red">Open</font>';
    }
  }else{
    $out .= '<font color="red">UNKNOWN'.$PV.'</font>';
  }
  $out .= '</caption>';
  return $out;
}

//_____________________________________________________________________________
function caget_flow_table($NAME, $PV1, $PV2, $PV3, $PV4)
{
  $ret1=1;
  $ret2=1;
  $ret3=1;
  $ret4=1;
  if($PV1 !="") exec("caget -w 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -t $PV2", $val2, $ret2);
  if($PV3 !="") exec("caget -w 1 -f 1 -t $PV3", $val3, $ret3);
  if($PV4 !="") exec("caget -w 1 -f 1 -t $PV4", $val4, $ret4);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);
  $subval3 = explode(" ",$val3[0]);
  $subval4 = explode(" ",$val4[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="16%">'.$NAME.'</td>';
  if($ret1==0 and $subval1[0]>=0){
    $out .= '<td align="center" width="22%">'.$subval1[0].'</td>';
  }else{
    $out .= '<td align="center" width="22%">n/a</td>';
  }
  if($ret2==0 and $subval2[0]>=0){
    $out .= '<td align="center" width="22%">'.$subval2[0].'</td>';
  }else{
    $out .= '<td align="center" width="22%">n/a</td>';
  }
  if($ret3==0 and $subval3[0]>=0){
    $out .= '<td align="center" width="20%">'.$subval3[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret4==0 and $subval4[0]>=0){
    $out .= '<td align="center" width="20%">'.$subval4[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

//_____________________________________________________________________________
function caget_output_table($NAME, $PV1, $PV2, $PV3)
{
  $ret1=1;
  $ret2=1;
  $ret3=1;
  if($PV1 !="") exec("caget -w 1 -t $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -t $PV2", $val2, $ret2);
  if($PV3 !="") exec("caget -w 1 -t -f 0 $PV3", $val3, $ret3);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);
  $subval3 = explode(" ",$val3[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="16%">'.$NAME.'</td>';
  if($ret1==0 and $subval1[0]>=0){
    $out .= '<td align="center" width="22%">'.$subval1[0].'</td>';
  }else{
    $out .= '<td align="center" width="22%">n/a</td>';
  }
  if($ret2==0 and $subval2[0]>=-100){
    $out .= '<td align="center" width="22%">'.$subval2[0].'</td>';
    $ret = 1;
    exec("caget -w 1 -t AIR:TPC:TEMP", $val, $ret);
    $temp = $val[0];
    if($ret==0 and $temp>=-100){
      $dp = $subval2[0];
      // M = 3.425x10^13 exp{-6137/(T+273.15)}
      $ppm = 3.425*(10**13)*exp(-6137/($dp+273.15));
      $ppm = sprintf('%.2f', $ppm);
      // $hum = 100*exp(17.502*$dp/(240.9+$dp))/exp(17.502*$temp/(240.9+$temp));
      // $hum = sprintf('%0.2f', $hum);
    }else{
      // $hum = "n/a";
      $ppm = "n/a";
    }
    // $out .= '<td align="center" width="20%">'.$hum.'</td>';
    $out .= '<td align="center" width="20%">'.$ppm.'</td>';
  }else{
    $out .= '<td align="center" width="22%">n/a</td>';
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret3==0 and $subval3[0]>=0){
    $out .= '<td align="center" width="20%">'.$subval3[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

//_____________________________________________________________________________
function caget_output_table2($NAME, $PV1, $PV2, $PV3, $PV4)
{
  $ret1=1;
  $ret2=1;
  $ret3=1;
  $ret4=1;
  if($PV1 !="") exec("caget -w 1 -t -f 3 $PV1", $val1, $ret1);
  if($PV2 !="") exec("caget -w 1 -t -f 2 $PV2", $val2, $ret2);
  if($PV3 !="") exec("caget -w 1 -t -f 2 $PV3", $val3, $ret3);
  if($PV4 !="") exec("caget -w 1 -t -f 0 $PV4", $val4, $ret4);

  $subval1 = explode(" ",$val1[0]);
  $subval2 = explode(" ",$val2[0]);
  $subval3 = explode(" ",$val3[0]);
  $subval4 = explode(" ",$val4[0]);

  $out  = '<tr>';
  $out .= '<td align="center" width="16%">'.$NAME.'</td>';
  if($ret1==0 and $subval1[0]>=0){
    $out .= '<td align="center" width="22%">'.$subval1[0].'</td>';
  }else{
    $out .= '<td align="center" width="22%">n/a</td>';
  }
  if($ret2==0 and $subval2[0]>0){
    $out .= '<td align="center" width="22%">'.$subval2[0].'</td>';
  }else{
    if($ret2==0 and $subval2[0]==0){
      $out .= '<td align="center" width="22%">>100</td>';
    }else{
      $out .= '<td align="center" width="22%">n/a</td>';
    }
  }
  if($ret3==0 and $subval3[0]>=0){
    $out .= '<td align="center" width="20%">'.$subval3[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  if($ret4==0 and $subval4[0]>=0){
    $out .= '<td align="center" width="20%">'.$subval4[0].'</td>';
  }else{
    $out .= '<td align="center" width="20%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

// GAS Pressure _______________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Gas Pressures</caption>';
echo '<tr>';
echo '<td align="center" width="16%">Name</td>';
echo '<td align="center" width="42%">Differential Pressure (Pa)</td>';
echo '<td align="center" width="42%">Air Pressure (Pa)</td>';
echo '</tr>';
print(caget_gas_table("SDC3", "GAS:SDC3:DIFP", ""));
print(caget_gas_table("SDC4", "GAS:SDC4:DIFP", ""));
print(caget_gas_table("TPC", "GAS:TPC:DIFP", "GAS:TPC:AIRP"));
echo '</table>';

echo '<br>';

// Mass Flow Controller  ______________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
print(caget_flow_status("GAS:TPC:STAT"));
echo '<tr>';
echo '<td align="center" width="16%">Name</td>';
echo '<td align="center" width="22%">FSet (cc/min)</td>';
echo '<td align="center" width="22%">FMon (cc/min)</td>';
echo '<td align="center" width="20%">VCur (%)</td>';
echo '<td align="center" width="20%">FTot (L)</td>';
echo '</tr>';
print(caget_flow_table("TPC", "GAS:TPC:FSET", "GAS:TPC:FMON",
		       "GAS:TPC:VCUR", "GAS:TPC:FTOT"));
echo '</table><br>';

// Output gas  ________________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>Gas Outputs</caption>';
echo '<tr>';
echo '<td align="center" width="16%">Name</td>';
echo '<td align="center" width="22%">Valve (V)</td>';
echo '<td align="center" width="22%">Oxygen (ppm)</td>';
echo '<td align="center" width="20%">Moisture (ppm)</td>';
/* echo '<td align="center" width="20%">Oxy. (ppm)</td>'; */
echo '<td align="center" width="20%">Spark (/min)</td>';
echo '</tr>';
print(caget_output_table2("TPC", "GAS:TPC:VALV", "GAS:TPC:OXY",
			  "GAS:TPC:MOI", "TPC:SPARK"));
echo '</table>';

?>
