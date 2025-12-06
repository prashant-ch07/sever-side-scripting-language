<?php
// for loop 
$num=5;
echo "The multiplication table is:<br>";
for($i=1;$i<=10;$i++)
{
 $mul=$num * $i;
 echo $mul."<br>";
}
?>
<hr><br>



<?php
// while loop

$i=1;
$sum=0;
while($i<=100)
{
 $sum=$sum +$i;
 $i=$i+1;
}
echo "The sum of natural number is=".$sum;
?>
<hr><br>


<?php
//dowhile loop
$i=2;
echo "The even numbers are:<br>";
while($i<=20)
{
echo $i."<br>";
$i=$i+2;

}
?>
<hr><br>



<?php
// foreach loop

$fruits =array("Apple","Banana","Orange","Papaya","Watermelon","Grape");
foreach($fruits as $fruit)
{
echo $fruit."<br>";
}
?>
<br>
<?php
echo "...................................<br>";
?>
<?php
$student =array("name:&nbsp;"=>"Ram Shrestha", 
"Address:&nbsp;" =>"Kathmandu", "Education:&nbsp;" => "BCA");
Foreach($student as $key =>$value)
{
echo ucfirst($key). "is" . $value . "<br>";
}
?>






