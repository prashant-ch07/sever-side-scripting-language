<?php
// function add($a, $b): int{
//     return  $a + $b;

// }
// add(b:10,a:20);

declare(strict_types=1);
function hello(String $name, int $age){
    echo "Hello $name Your age is $age";
}

hello("ram", 23);
// enforcing on return data type

// function hi(String $name, int $age):String {
//     return "Hello $name your age is $age";
    
// }
// echo hi("shyam",24);

function hi(String $name, int $age):array {  
 return [ $name , $age];
    
}
print_r(hi("shyam",24));


?>
