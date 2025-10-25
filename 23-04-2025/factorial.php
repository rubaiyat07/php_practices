<!DOCTYPE html>
<html>
<head>
	<title>Factorial Count</title>
</head>
<body>

	<form method="post">
		<label>Enter a Number</label>
		<input type="text" name="number">
		<input type="submit" name="submit" value="Check">
	</form>

</body>
</html>

<?php

error_reporting(0);

if($_POST['submit'] == 'Check')
{
	$input = $_POST['number'];

	$fact = 1;

	for ($i = $input; $i >=1 ; $i--) 
	{
		$fact = $fact * $i;
	}

	echo "<br>"."The factorial of the number is:".$fact;
}

?>