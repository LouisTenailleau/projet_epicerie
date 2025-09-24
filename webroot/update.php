<?php

function nl() { echo '<br/>'; }
function nl2() { nl(); nl(); }

nl();
echo "MISE A JOUR DU SITE WEB EN COURS";
nl();
echo "...";
nl2();

$CMD = "cd ../ ; ./UPDATE";
//$CMD = "git pull";
//$CMD = 'ls -lart';
echo $CMD;
$output = shell_exec($CMD);
echo "<pre>$output</pre>";
nl2();

echo "MISE A JOUR TERMINÉE";
nl2();

phpinfo();

exit;

# Affichage du fichier de config
#$f = "../config/app_local.php";
$f = "../config/ENV.sh";
$input = fopen($f, "r") or die("Unable to open file!");
##echo fread($myfile,filesize($f));
while(!feof($input)) {
	// Display each line
	echo fgets($input). "<br>";
}
fclose($input);

?>
