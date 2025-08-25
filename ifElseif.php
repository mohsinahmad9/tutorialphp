<?php
$marks = 134;
$per = $marks/5;
if($per>75)
{
    $result = "Division : Distinction";
}
else if($per>60)
{
    $result = "Division : First";
}

else if($per>45)
{
    $result = "Division : Second";
}

else if($per>33)
{
    $result = "Division : Third";
}
else 
{
    $result = "Result : Fail";
}

echo "Marks Obtained : ",$marks,"<br>";
echo "Percentage : ",$per,"<br>";
echo $result,"<br>";

?>