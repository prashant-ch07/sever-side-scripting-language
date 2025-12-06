<?php
$countries = [
  "np" => 'Nepal',
  "in" => 'Indial',
  "ch" =>  'China'
];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $country = $_POST['country'];
    echo "you selected $country. <br>";
}



?>
<form action="" method = "POST">

  Select your Country:
  <select name="country" >
    <option value="Nepal" <?php if($country =='Nepal') echo 'selected' ?>>Nepal</option>
    <option value="India" <?php if($country =='India') echo 'selected' ?>>India</option>
    <option value="China" <?php if($country =='China') echo 'selected' ?>>China</option>
  </select><br>
  <input type="submit" value="Submit">

</form>