<body>
<h1>$_GET Variable Example</h1>
<form method="get" action="<?php echo $_SERVER['PHP_SELF']; 
?>">
User Neme <input type="text" name="username" />
<input type="submit" value="save" />
</form>
17
<?php 
if($_SERVER["REQUEST_METHOD"]=="GET")
{
//Collect value of input field
$username =$_GET['username'];
if(empty($username))
{
echo "User name is empty";
}
else
{
echo "Entered user name is="."<b>".$username."</b>";
}
}
?>
</body>