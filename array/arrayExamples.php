<?php
// Numeric index array
$laptops= array("lenvo","Dell","Asus","Hp");
for($i= 0; $i<count($laptops); $i++)
{
echo $laptops[$i];
echo "<br>";
}
?>
<br><hr>


<?php
// Associative array
$animals = array(
    "Lion" => "wild",
    "Sheep" => "domestic",
    "Tiger" => "wild",
    "Buffalo" => "domestic"
);

foreach($animals as $key => $value)
{
    echo "key = " . $key . " value = " . $value . "<br>";
}

?>
<br><hr>



<?php 
//Multi-dimensional array
$movies=array(
"Fiction" =>array("Action and Advanture","Alternative history","Anthology"),
"Nonfiction" =>array("Biology","Autobography","Diary")
);
echo '<pre>';

print_r($movies);
echo '</pre>';
?>


