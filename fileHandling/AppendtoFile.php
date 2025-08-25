<?php
$myfile = fopen("newfile.txt", "a") or die("Unable to open file!");
$txt = "\nThis data is from append file \n";
fwrite($myfile, $txt);
$txt = "Bye bye\n";
fwrite($myfile, $txt);
fclose($myfile);
?>