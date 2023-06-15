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

// Air Conditions _____________________________________________________________
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN V895 VME Discri.</caption>';
echo '<tr>';
echo '<td align="center" width="15%">Host</td>';
echo '<td align="center" width="15%">Addr.</td>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="30%">Name</td>';
echo '<td align="center" width="30%">Vth [mV]</td>';
echo '</tr>';
print(caget_v895("vme05", "0xdc16", "ch0", "BAC", "CAENV895:VME05:CH1"));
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
?>
