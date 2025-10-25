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

	 	while (!feof($file)) 
	 	{
	 	    $data = fgets($file);
	 	    $marks = explode("=",$data);

	 	    if($id == $marks[0])
	 	    {
	 	    	echo "Name:".$marks[1]." "."ID:".$this->id.",Batch:".$this->batch."has got".$marks[2]."marks";
	 	    }
	 	}
	 }
}



?>

<!DOCTYPE html>
<html>
<head>
	<title>Student Result</title>
</head>
<body>

	<form method="post" action="">
		Enter ID:<input type="text" name="id"><br><br>
		<input type="submit" name="submit" value="Show Result">
	</form>

	<?php

		$obj = new Result($id,$name,64);

	?>

</body>
</html>