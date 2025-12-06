<body>
<h1>$_REQUEST Example</h1>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; 
?>">
User Neme <input type="text" name="username" />
<input type="submit" value="save" />
</form>
<?php 
if($_SERVER["REQUEST_METHOD"]=="POST")
{
//Collect value of input field
$username = $_REQUEST['username'];
if(empty($username))
{
echo "User name is empty";
}
else
{
15
echo "Entered user name is="."<b>".$username."</b>";
}
}
?>
</body>