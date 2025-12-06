<?php
$wt = ["ram" => 20, "hari" => 15];
$se = ["ram" => 18, "shyam" => 18];

$marks_obtained = array_merge_recursive($se,$wt);
print_r($marks_obtained);

$keys = array_keys($marks_obtained);

$values = array_values($marks_obtained);

print_r($keys);
print_r($values);

