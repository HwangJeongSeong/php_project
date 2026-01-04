<?php

$x = 5;

function myTest() {
    global $x;
    $x++;
    echo "변수 x의 출력값 $x";
    echo "<br>";
}
myTest();

echo "변수 x의 출력값 $x";
?>