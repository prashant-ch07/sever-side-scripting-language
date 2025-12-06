<?php
// Arithmetic
$a = 8; $b = 3;
echo $a + $b;  
echo $a - $b;  
echo $a * $b;  
echo $a / $b;  
echo $a % $b;  

// Assignment
$x = 5;
$x += 2; echo $x; 

// Comparison
var_dump($a == $b);   
var_dump($a > $b);    

// Increment / Decrement
$y = 1;
echo ++$y; 
echo $y--;

// Logical
$logged = true; $admin = false;
var_dump($logged && $admin); 
var_dump($logged || $admin); 

// String
$str = "Hello";
$str .= " World";
echo $str; 

// Array
$arr1 = ["a"=>1]; $arr2 = ["b"=>2];
print_r($arr1 + $arr2); 

// Ternary
$age = 18;
echo ($age >= 18) ? "Adult" : "Minor";





// Bitwise
$m = 6; $n = 3;
echo $m & $n; // 2
?>