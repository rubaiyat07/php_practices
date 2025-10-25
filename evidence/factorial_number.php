<!DOCTYPE html>
<html>
<head>
	<title>Factorial Number</title>
	<style>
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
			<label>Enter a Number</label><br>
			<input type="text" name="number"><br>
			<input type="submit" name="submit" value="Check">
		</form>

		<?php
		error_reporting(0);

		if($_POST['submit'] == 'Check')
		{
			$input = $_POST['number'];

			
				$fact = 1;
				for ($i = $input; $i >= 1; $i--) 
				{
					$fact *= $i;
				}
				echo "<div class='result'>The factorial of the number<strong>$input</strong> is: <strong>$fact</strong></div>";
			
		}

		?>
	</div>

</body>
</html>
