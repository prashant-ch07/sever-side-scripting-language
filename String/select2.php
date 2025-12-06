<?php
$countries = [
  'np' => 'Nepal',
  'in' => 'Indial',
  'ch' =>  'China'
];
$country = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $country = $_POST['country'];
    if(key_exists( $country, $countries)){
        
        echo "you selected ".$countries[$country]. "<br>";
    }else{
        echo 'please select a country';
    }
}



?>
<form action="" method = "POST">

  Select your Country:
  <select name="country" id = "country" >
    <option value="" >Select a country</option>
    <?php 
    foreach($countries as $code => $name){
         echo "<option value ='$code' > $name </option>";
    }
    ?>
    
  </select><br>
  <input type="submit" value="Submit">

</form>