<?php

$name = "ram";
$age = 34;

echo "Hello $name , your age is $age. \n";

    function abc()  {
        
        $GLOBALS['name'] ="Hari";// changing value of $name defined in global scope
        global $name; // making $name defined in global accessible in local scope
         
        $address = "Brt"; // creating local variable
        $GLOBALS['address'] = $address; // creating global variable i local

        echo "Hello $name you live in $address";

    }
hello();
echo "Hello $name : $address\n";


