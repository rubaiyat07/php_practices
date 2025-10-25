<?php
error_reporting(0);

$result = "";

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
		$result =  "<div class='result'>$num is not a prime number</div>";
	}

	else
	{
		$result =  "<div class='result'>$num is a prime number</div>";
	}
}



?>

<!DOCTYPE html>
<html>
<head>
	<title>Prime Number Check</title>
	<style type="text/css">
		body 
		{
			font-family: Arial, sans-serif;
			background-color: #f4f4f4;
			display: flex;
			justify-content: center;
			align-items: center;
			height: 100vh;
			margin: 0;
		}
		.container 
		{
			background-color: #fff;
			padding: 30px;
			box-shadow: 0 0 10px rgba(0,0,0,0.1);
			border-radius: 10px;
			text-align: center;
		}
		input[type="text"] 
		{
			padding: 10px;
			width: 200px;
			margin-top: 10px;
			margin-bottom: 20px;
			border: 1px solid #ccc;
			border-radius: 5px;
			font-size: 16px;
		}
		input[type="submit"] 
		{
			padding: 10px 20px;
			background-color: #28a745;
			color: white;
			border: none;
			border-radius: 5px;
			font-size: 16px;
			cursor: pointer;
		}
		input[type="submit"]:hover 
		{
			background-color: #218838;
		}
		.result 
		{
			font-size: 18px;
			margin-top: 20px;
			color: #333;
		}
	</style>
</head>
<body>
	<div class="container">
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
	<?php
			echo $result;
		?>
</div>

</body>
</html>