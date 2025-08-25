<?php 
    $d = date('y.m.d');
    echo $d,"<br>";
    
    $d = date('y/m/d');
    echo $d,"<br>";
    $d = date('d/m/y');
    echo $d,"<br>";
    $d = date('d/m');
    echo $d,"<br>";
    $d = date("h:m:sa");
    echo $d,"<br>";

    $defdate = mktime(11, 14, 54, 8, 12, 2014);
   echo "Created date is " . date("Y-m-d h:i:sa", $defdate);


?>