<?php

//readfile("info.txt");
// $file = fopen("info.txt","r") or die("file doesnot exists");

// while(!feof($file)){

//     echo fgetc($file);
//     // echo "<br>";
// }

$file = fopen("info.txt","w") or die("file doesnot exists");

fwrite($file,"Hello ram");
fwrite($file," Hello shyam ");


fclose($file);



?>