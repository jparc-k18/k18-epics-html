<?php
require "putenv.php";

putenv("EPICS_CA_ADDR_LIST=192.153.109.232");

function caget_ess_table($NAME, $PV)
{
  exec("caget -w 1 -t HDESS:K18_".$NAME.":".$PV."_VSET", $val1, $ret1);
  exec("caget -w 1 -t HDESS:K18_".$NAME.":".$PV."_VMON", $val2, $ret2);
  exec("caget -w 1 -t HDESS:K18_".$NAME.":".$PV."_IMON", $val3, $ret3);

  $out  = '<tr>';
  $out .= '<td align="center" width="31%">'.$PV.'</td>';
  if($ret1==0){
    $out .= '<td align="center" width="23%">'.$val1[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  if($ret2==0){
    $out .= '<td align="center" width="23%">'.$val2[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  if($ret3==0){
    $out .= '<td align="center" width="23%">'.$val3[0].'</td>';
  }else{
    $out .= '<td align="center" width="23%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

function caget_ccg_table($NAME)
{
  exec("caget -w 1 -t HDESS:K18_".$NAME.":CCG_PMON", $val1, $ret1);

  $out  = '<tr>';
  $out .= '<td align="center" width="31%">'.$NAME.' (Pa)</td>';
  if($ret1==0){
    $out .= '<td align="center" width="69%">'.sprintf('%.3e',$val1[0]).'</td>';
  }else{
    $out .= '<td align="center" width="69%">n/a</td>';
  }
  $out .= '</tr>';
  return $out;
}

// K1.8 ESS1 ---------------------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>K1.8 ESS1 Status</caption>';
echo '<tr>';
echo '<td align="center" width="31%">Electrode</td>';
echo '<td align="center" width="23%">VSET(kV)</td>';
echo '<td align="center" width="23%">VMON(kV)</td>';
echo '<td align="center" width="23%">IMON(&mu;A)</td>';
echo '</tr>';

print(caget_ess_table("ESS1","POS"));
print(caget_ess_table("ESS1","NEG"));

echo '</table>';

echo '<br>';

// K1.8 ESS2 ---------------------------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>K1.8 ESS2 Status</caption>';
echo '<tr>';
echo '<td align="center" width="31%">Electrode</td>';
echo '<td align="center" width="23%">VSET(kV)</td>';
echo '<td align="center" width="23%">VMON(kV)</td>';
echo '<td align="center" width="23%">IMON(&mu;A)</td>';
echo '</tr>';

print(caget_ess_table("ESS2", "POS"));
print(caget_ess_table("ESS2", "NEG"));

echo '</table>';
echo '<br>';

// K1.8 ESS Vacuum Status ----------------------------------------------------------------
echo '<table border="1" width="600" cellspacing="0" cellpadding="0" align="left">';
echo '<caption><br>K1.8 ESS Vacuum Status</caption>';

print(caget_ccg_table("ESS1"));
print(caget_ccg_table("ESS2"));

echo '</table>';

?>
