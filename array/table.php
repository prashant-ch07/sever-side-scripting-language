<?php
$students = [
    ["name" => "Ram", 
     "address" => "Brt",
     "phone" => 98478,
    "email"=> "ram438@gmail.com"],
    [
        "name" => "shyam", 
     "address" => "Itahari",
     "phone" => 98363,
    "email"=> "shyam389@gmail.com"
    ],
    [
        "name" => "hari", 
     "address" => "jhapa",
     "phone" =>94847,
    "email"=>"hari839@gmail.com"
    ]
    
];
?>

<table border="1">

<tr>
    <th>Name</th>
    <th>Address</th>
    <th>Phone</th>
    <th>Email</th>
</tr>
<?php foreach($students as $student){
   echo "<tr>";

   echo "<td>".$student['name']."</td>";
   echo "<td>".$student['address']."</td>";
   echo "<td>".$student['phone']."</td>";
   echo "<td>".$student['email']."</td>";
    
    "</tr>";

}
?>

</table>