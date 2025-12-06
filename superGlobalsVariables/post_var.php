<body>
<h1>$_POST Variable Example</h1>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; 
?>">
User Neme <input type="text" name="username" />
<input type="submit" value="save" />
</form>
<?php 
if($_SERVER["REQUEST_METHOD"]=="POST")
{
//Collect value of input field
$username = $_POST['username'];
if(empty($username))
{
16
echo "User name is empty";
}
else
{
echo "Entered user name is="."<b>".$username."</b>";
}
}
?>
</body>