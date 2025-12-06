<?php
echo "<pre>";
print_r($_FILES);
echo "</pre>";

?>

<form method="POST" enctype="multipart/ form-data" >
    File: <input type="file" name="profile" ><br>
    <input type="submit" value="upload">
    





</form>