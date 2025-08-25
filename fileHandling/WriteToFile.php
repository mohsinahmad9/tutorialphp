<?php
$myfile = fopen("newfile2.txt", "w") or die("Unable to open file!");
$txt = "My name is Rupinder\nI am also learning Php at Credible Academy";
fwrite($myfile, $txt);
$txt = "I am from Nagal\n";
fwrite($myfile, $txt);
fclose($myfile);
echo "file writing done";
?>