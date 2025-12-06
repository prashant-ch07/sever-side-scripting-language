<?php
$name = "Prashant";
$age = 21;
$address = "Nepal";
$course = "BCA";
$cgpa = 3.75;
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
</head>
<body>

<h1>Student Profile</h1>

<table border="1" >
<tr><td>Name</td><td><?php echo $name; ?></td></tr>
<tr><td>Age</td><td><?php echo $age; ?></td></tr>
<tr><td>Address</td><td><?php echo $address; ?></td></tr>
<tr><td>Course</td><td><?php echo $course; ?></td></tr>
<tr><td>CGPA</td><td><?php echo $cgpa; ?></td></tr>
</table>

</body>
</html>
