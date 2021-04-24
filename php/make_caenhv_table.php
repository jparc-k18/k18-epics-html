<?php // -*- php -*-
require "caget_caenhv.php";

$board = $_GET["board"];
$desc  = $_GET["desc"];
$host  = $_GET["host"];
$crate = $_GET["crate"];
$type  = $_GET["type"];
$slot  = $_GET["slot"];
$maxch = $_GET["maxch"];

$ret = exec('read-caenhv --host '.$host.' --user admin --pass admin --type '.$type.' --slot '.$slot.' --maxch '.$maxch.' --action getname');
$name = explode(" ", $ret);

echo '<table border="1" width="700" cellspacing="0" cellpadding="0" align="left">';
echo '<caption>CAEN HV Crate#'.$crate.' Slot#'.$slot.' BdStatus=';
print(caget_board_status($crate, $slot));
echo '<br>'.$board.' '.$maxch.'Ch '.$desc.'</caption>';
echo '<tr>';
echo '<td align="center" width="10%">Ch</td>';
echo '<td align="center" width="20%">Device</td>';
echo '<td align="center" width="15%">V0Set(V)</td>';
echo '<td align="center" width="15%">I0Set(&mu;A)</td>';
echo '<td align="center" width="15%">VMon(V)</td>';
echo '<td align="center" width="15%">IMon(&mu;A)</td>';
echo '<td align="center" width="10%">Pw</td>';
echo '</tr>';

for($i=0; $i<$maxch; ++$i){
  print(caget_caenhv_table("CAENHV:CRATE".$crate.":SLOT".$slot.":CH".$i,
			   $i, $name[$i]));
}

echo '</table>';

?>
