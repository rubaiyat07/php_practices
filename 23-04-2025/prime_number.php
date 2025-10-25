<?php
error_reporting(0);

if(isset($_POST['submit']))
{
	$num = $_POST['num'];

	for ($i = 2; $i < $num; $i++) 
	{
		if($num % $i == 0)
		{
			
			$myval = True; 
		}
	}

	if(isset($myval) && $myval)
	{
		echo "$num is not a prime number";
	}

	else
	{
		echo "$num is a prime number";
	}
}



?>

<!DOCTYPE html>
<html>
<head>
	<title>Prime Number Check</title>
</head>
<body>
	<form method="post">
		<table>
			<tr>
				<td>Enter Number:</td>
				<td>
					<input type="text" name="num">
				</td>
			</tr>
			<tr>
				<td colspan="2" align="center">
					<input type="submit" name="submit" value="Check">
				</td>
			</tr>
		</table>
	</form>

</body>
</html>