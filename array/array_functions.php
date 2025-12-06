<?php
// array functions

// $boys = array("ram","shyam","hari");
// $girls = ["sita", "gita","rita"];

// print_r($boys);

// sort($boys);

// print_r($boys);

// rsort($boys);
// print_r($boys);

// $students = array_merge($boys, $girls);

// print_r($students);
// array_push($students,"sanam","sabnam");


// print_r($students);
// array_pop($students);
// print_r($students);

// array_unshift($students,"Abhishek");
// print_r($students);

// array_unshift($students);
// print_r($students);

// if(array_find($students,"ram")){
//     echo "exists";
// }else{
//     echo "doesnot exists";
// }

// $stu = array_slice($students, 0,3);
// print_r($stu);

$arr = [1,2,3,4,5,6,7,8];
$new_array = array_slice($arr, 1, 3);

var_dump($arr);
// var_dump($new_array);

// removing items

array_splice($arr,1,3);
print_r($arr);

// adding items
array_splice($arr,1,0,["ram","shyam","hari"]);
print_r($arr);




?>

