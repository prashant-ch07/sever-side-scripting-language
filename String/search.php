<?php
print_r($_GET);
if(isset($_GET{'btn_search'})){
    echo "search Button Clicked";

}







?>
<h2>Search Users</h2>

<form action= "search.php">
    search: <input type="text" name="q" id="q"><br>
    <input type="reset" value="clear">
    <input type="submit"  name="submit_btn" value="search">

</form> 

<h2>Search country</h2>

<form action= "">
    search: <input type="text" name="q" id="q"><br>
    <input type="reset" value="clear">
    <input type="submit"  name="submit_btn" value="search">

</form>