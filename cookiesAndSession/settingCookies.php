<?php
// setting cookies Example
// When the user submits the login form
if (isset($_POST['login'])) {
    $username = $_POST['username'];

    // If user checked "Remember Me"
    if (isset($_POST['remember'])) {
        
        setcookie("savedUser", $username, time() + (7 * 24 * 60 * 60));
    }

    echo "Login successful!";
}
?>
<form method="post">
    Username: <input type="text" name="username" value="<?php echo isset($_COOKIE['savedUser']) ? $_COOKIE['savedUser'] : ''; ?>">
    <br>
    <input type="checkbox" name="remember"> Remember Me
    <br>
    <button type="submit" name="login">Login</button>
</form>
