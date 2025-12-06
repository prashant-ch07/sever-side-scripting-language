<?php

$greet = function($name){
    return "Hello $name";
};
$greet = fn($name) => "hello $name";
echo $greet("Ram");
$greet1 = fn(name) => "hello "


?>
