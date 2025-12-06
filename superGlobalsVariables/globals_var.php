<body>
<h1>Example program of $GLOBALS Variable</h1>
<?php 
$x =25;
$y = 25;
function add()
{
$GLOBALS['z'] = $GLOBALS['x'] + $GLOBALS['y'];
}
add();
echo "The sum of two number is=".$z;
?>
</body>