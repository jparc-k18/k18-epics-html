<?php
require "putenv.php";

$flag = 0;
function ess_status($PV)
{
  global $flag;
  exec("caget -w 1 -t $PV", $val, $ret);
  if($ret!=0 || $val[0]>50 || $val[0]<-10){
    $flag += 1;
  }
}
ess_status("HDESS:K18_ESS1:POS_IMON");
ess_status("HDESS:K18_ESS1:NEG_IMON");
ess_status("HDESS:K18_ESS2:POS_IMON");
ess_status("HDESS:K18_ESS2:NEG_IMON");
echo json_encode($flag)

// HDESS:K18_ESS1:POS_IMON

?>
