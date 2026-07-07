<?php // -*- php -*-
require "putenv.php";

function caget_v895($HOST, $ADDR, $CH, $NAME, $PV)
{
  $ret=1;
  if($PV !="") exec("caget -w 1 -f 0 -t $PV", $val, $ret);
  $subval = explode(" ",$val[0]);
  $out  = '<tr>';
  $out .= '<td align="center" width="240">'.$HOST.'</td>';
  $out .= '<td align="center" width="240">'.$ADDR.'</td>';
  $out .= '<td align="center" width="240">'.$CH.'</td>';
  $out .= '<td align="center" width="240">'.$NAME.'</td>';
  if($ret==0){
    $out .= '<td align="center" width="120">'.$subval[0].'</td>';
  }else{
    $out .= '<td align="center" width="120">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_pmx($NAME)
{
  $ret1=1;
  $PV1 = "PMX:".$NAME.":VMON";
  if($PV1 !="") exec("caget -w 1 -f 4 -t $PV1", $val1, $ret1);
  $subval1 = explode(" ",$val1[0]);
  $PV2 = "PMX:".$NAME.":IMON";
  if($PV2 !="") exec("caget -w 1 -f 4 -t $PV2", $val2, $ret2);
  $subval2 = explode(" ",$val2[0]);
  $out  = '<tr>';
  $out .= '<td align="center" width="20%">'.$NAME.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="40%">'.$subval1[1].'</td>';
  }else{
    $out .= '<td align="center" width="40%">n/a</td>';
  }
  if($ret2==0){
    $out .= '<td align="center" width="40%">'.$subval2[1].'</td>';
  }else{
    $out .= '<td align="center" width="40%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

// V895 Conditions _____________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN V895 VME Discri.</caption>';
echo '<tr>';
echo '<td align="center" width="15%">Host</td>';
echo '<td align="center" width="15%">Addr.</td>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="30%">Name</td>';
echo '<td align="center" width="30%">Vth [mV]</td>';
echo '</tr>';
print(caget_v895("vme05", "0xdc16", "ch0", "BAC1", "CAENV895:VME05:CH1"));
print(caget_v895("vme05", "0xdc16", "ch2", "BAC2", "CAENV895:VME05:CH3"));
print(caget_v895("vme05", "0xdc16", "ch3", "E75FMBAC2", "CAENV895:VME05:CH4"));
print(caget_v895("vme05", "0xdc16", "ch4", "SAC1", "CAENV895:VME05:CH5"));
print(caget_v895("vme05", "0xdc16", "ch5", "E75FMBAC1", "CAENV895:VME05:CH6"));
print(caget_v895("vme05", "0xdc16", "ch7", "E75LFBAC",  "CAENV895:VME05:CH8"));
print(caget_v895("ctrl2", "0xdc10", "ch0", "WC-1", "CAENV895:CTRL2:CH1"));
print(caget_v895("ctrl2", "0xdc10", "ch1", "WC-2", "CAENV895:CTRL2:CH2"));
print(caget_v895("ctrl2", "0xdc10", "ch2", "WC-3", "CAENV895:CTRL2:CH3"));
print(caget_v895("ctrl2", "0xdc10", "ch3", "WC-4", "CAENV895:CTRL2:CH4"));
print(caget_v895("ctrl2", "0xdc10", "ch4", "WC-5", "CAENV895:CTRL2:CH5"));
print(caget_v895("ctrl2", "0xdc10", "ch5", "WC-6", "CAENV895:CTRL2:CH6"));
print(caget_v895("ctrl2", "0xdc10", "ch6", "WC-7", "CAENV895:CTRL2:CH7"));
print(caget_v895("ctrl2", "0xdc10", "ch7", "WC-8", "CAENV895:CTRL2:CH8"));
print(caget_v895("ctrl2", "0xdc10", "ch8", "WC-9", "CAENV895:CTRL2:CH9"));
print(caget_v895("ctrl2", "0xdc10", "ch9", "WC-10", "CAENV895:CTRL2:CH10"));
print(caget_v895("ctrl2", "0xdc10", "ch13", "WC-11", "CAENV895:CTRL2:CH14"));
print(caget_v895("ctrl2", "0xdc10", "ch11", "WC-12", "CAENV895:CTRL2:CH12"));
print(caget_v895("ctrl2", "0xdc19", "ch0", "AC1-SUM", "CAENV895:CTRL2:CH17"));
echo '</table>';
echo '<br>';
// PMX Conditions _____________________________________________________________
echo '<table border="1" width="500" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>PMX SDCout Discri and HBX LSO HV.</caption>';
echo '<tr>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="40%">VMon [V]</td>';
echo '<td align="center" width="40%">IMon [mA]</td>';
echo '</tr>';
print(caget_pmx("SDC3_VTH"));
print(caget_pmx("SDC4_VTH"));
print(caget_pmx("SDC5_VTH"));
print(caget_pmx("LSO1"));
print(caget_pmx("LSO2"));
echo '</table>';
?>
