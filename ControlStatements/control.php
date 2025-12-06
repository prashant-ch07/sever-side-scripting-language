<?php
//if
//if else
//if-else-if

$age = 18;

if($age < 18){
    echo "you can't vote";
    exit();
}else {
    if ($age == 18){
        echo "Welcome new voter\n";
    }
    echo "You can vote";
} 
if ($age > 80){
    echo "Welcome senior citizen to voting booth";
}else if ($age > 18){
    echo "Hello voter,welcome to voting booth";
}else if ($age == 18){
    echo "Hello new voter";
}else{
    echo "Sorry, You can't vote"; 
}

?>
