<?php
// associative array

$students = [];
$students["ravi"]=20;
$students["rishav"]=25;
// $students [] = 30;

$marks = [

    "ram"=> 25,
    "shyam"=> 28,
    "hari"=> 20
];

print_r($students);
print_r($marks);

foreach($marks as $mark){
    echo $mark . "\n";

    foreach ($marks as $students => $mark){
        echo "$student score $mark marks.";
    }
}

$keys = array_keys($marks);
for ($i = 0; $i < count($keys); $i++){
    echo "\n" .$keys [$i]. "\n;";
    echo $marks[$keys[$i]];
}


$keys = array_keys($marks);
$values = array_values($marks);
echo "\n\n";

for($i = 0; $u < count($keys);$i++){
    echo $keys[$i]. "=>";
}


?>