<?php

if($_SERVER['REQUEST_METHOD'] == 'GET'){
    echo "GET Method use";
    print_r($_GET);

if(isset($_GET['search_button'])){
    echo "POST Method use";

    $search = $_GET['search'];
    $password = $_GET['password'];

    echo "Form Data: ". $search . "" . $password . "<br>";
}
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    echo "POST method used";
}

echo $_SERVER['PHP_SELF'] . "script is running";







?>

<h2>Search Form</h2>

<form method="POST">
    <!-- get = unsensitive data 
    post = sensitive data -->

 Search: <input type="text" name="search" id="search"><br><br>
 Password: <input type="password" name="password" id="password"><br><br>

 <input type="reset" value="clear">
 <input type="submit" value="search">


</form>