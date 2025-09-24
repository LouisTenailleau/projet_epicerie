<?php

function nl() { echo '<br/>'; }
function nl2() { nl(); nl(); }

#print_r($_GET);
$onoff = isset($_GET['ON']) ? 'ON' : 'OFF';

$CMD = "cd ../ ; ./SCRIPTS/SET_DEBUG_MODE $onoff";
//$CMD = "git pull";
//$CMD = 'ls -lart';
echo $CMD;
$output = shell_exec($CMD);
echo "<pre>$output</pre>";
nl2();

#phpinfo();

?>
