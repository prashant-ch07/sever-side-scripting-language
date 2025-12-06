<?php
// Access Session Data
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];

    
    $_SESSION['username'] = $username;

    echo "Welcome, " . $_SESSION['username'];
}
?>
<form method="post">
    Username: <input type="text" name="username">
    <br>
    <button type="submit" name="login">Login</button>
</form>
