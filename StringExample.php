<?php
    $first_name = "kartik";
    $last_name = "panwar";
    echo "Hello $first_name";

    //Check Length
    $len = strlen($last_name);
    echo "<br> Length of last name ",$len;

    //Convert lowerCase to Upper Case
    $upper = strtoupper($first_name);
    echo "<br>strtoupper() ",$upper;


    //Substring
    $txt = "abcdefghi";


    $sub = substr($txt,0, 2);
    $sub = substr($txt, 2);
    echo "<br>Substr : ", $sub;

    //replace
    $greet = "Hello & Welcome";
    $greet2 = str_replace("Welcome", "Namaste", $greet);
    echo "<br>Replace :  ", $greet2;

    $text = "Apple, Banana, Orange";
    $fruits = explode(", ", $text); // Splits by ", "
    print_r($fruits);

?>