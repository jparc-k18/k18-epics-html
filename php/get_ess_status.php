<?php
require "putenv.php";

$flag = 0;
function ess_status($NAME, $PV)
{
  global $flag;
  exec("caget -w 1 -t $NAME:$PV:IMON", $val, $ret);
  if($ret!=0 || $val[0]>50 || $val[0]<-10){
    $flag += 1;
  }
}
ess_status("ESS1", "POS");
ess_status("ESS1", "NEG");
ess_status("ESS2", "POS");
ess_status("ESS2", "NEG");
echo json_encode($flag)
?>
