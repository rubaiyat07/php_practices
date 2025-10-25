<?php

error_reporting(0);
class Result
{
	public $id;
	public $name;
	public $batch;

	public function __construct($id, $name, $batch)
	{
		$this->id = $_POST['id'];
		$this->name = $name;
		$this->batch = $batch;
		$this->result($this->id);
	}

	public function result($id)
	{
		$file = fopen('result.txt', 'r');
		$found = false;

		echo "<div class='result-section'>";

		while (!feof($file))
		{
			$data = fgets($file);
			$marks = explode("-", $data);

			if ($id == $marks[0]) 
			{
				echo "<div class='success'>
						<h2>Result Found</h2>
						<p><strong>Name:</strong> ".$marks[1]."</p>
						<p><strong>ID:</strong> ".$this->id."</p>
						<p><strong>Marks:</strong> ".$marks[2]."</p>
					  </div>";
				$found = true;
				break;
			}
		}
		if (!$found) 
		{
			echo "<div class='error'>
					<h2>Not Found</h2>
					<p>No result found for ID: ".$this->id."</p>
				  </div>";
		}

		echo "</div>";
	}
}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Result</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			background-color: #eef2f7;
			padding: 40px;
		}

		form {
			background-color: #ffffff;
			max-width: 400px;
			margin: 0 auto;
			padding: 30px;
			border-radius: 8px;
			box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
		}

		input[type="text"] {
			width: 93%;
			padding: 12px;
			margin-bottom: 20px;
			border-radius: 5px;
			border: 1px solid #ccc;
			font-size: 16px;
		}

		input[type="submit"] {
			width: 100%;
			padding: 12px;
			background-color: #3498db;
			color: white;
			border: none;
			border-radius: 5px;
			cursor: pointer;
			font-size: 16px;
		}

		input[type="submit"]:hover {
			background-color: #2980b9;
		}

		.result-section {
			max-width: 500px;
			margin: 30px auto;
			padding: 20px;
		}

		.success, .error {
			padding: 20px;
			border-radius: 8px;
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
		}

		.success {
			background-color: #e6f4ea;
			color: #2e7d32;
			border-left: 5px solid #2e7d32;
		}

		.error {
			background-color: #fbeaea;
			color: #c0392b;
			border-left: 5px solid #c0392b;
		}

		.success h2, .error h2 {
			margin-top: 0;
		}
	</style>
</head>
<body>

	<form method="post" action="">
		<h2 style="text-align:center;">Student Result</h2>
		<input type="text" name="id" placeholder="Enter Student ID">
		<input type="submit" name="submit" value="Show Result">
	</form>

	<p>
		<?php
		$obj = new Result($id,$name,64);
		?>
	</p>

</body>
</html>
