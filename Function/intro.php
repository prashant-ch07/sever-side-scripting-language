
<?php
// introduction to function
// named 

function hello(){

    echo "Hello BCA 4th.";
}
hello();

// function with parameters

function hello_user($name){
    echo "Hello $name ";
}
$user = "ram";
hello_user($user);

// parameters with defaults value

function add($a=1, $b = 4, $c=3)  {
    echo $a + $b + $c;
    
}
add();

// function with named arguments

function div($a, $b){
    $a / $b;

}
div(b:1,a:5);

function hello_na($name,$age)  {
    echo "Hello $name your age is $age";
    
}
hello_na(age:20, name:"Ram");


// function with return statement

function can_vote($age){
    if($age>=18){
        echo "you can vote";
    }else{
        echo "you can't vote";
    }
}
if(can_vote(19)){
    echo "welcome to booth";
}
if(can_vote(19)){
    echo "give your nails to paint";
}


?>