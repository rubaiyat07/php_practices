<!DOCTYPE html>
<html>
<head>
	<title>File Upload</title>
</head>
<body>
	<h1>Select Ypur Photograph</h1>

	<?php

		$upload_dir = "upload";
		if(isset($_FILES['fupload']))
		{
			$file_name = $_FILES['fupload']['name'];
			$file_type = $_FILES['fupload']['type'];

			if($file_type == "image/jpg" or $file_type == "image/png" or $file_type == "image/jpeg")
			{
				//move_uploaded_file(filename, destination)
				copy($_FILES['fupload']['tmp_name'], "$upload_dir/$file_name");

				print "<img src='$upload_dir/$file_name' width='200'  height='150'>";
				echo "<br>";
				print "Path:".$_FILES['fupload']['tmp_name']."<br>";
				print "Name: $file_name<br>";
				print "Size:".$_FILES['fupload']['size']."<br>";
				print "type of the file is:$file_type";

			}

			else
			{
				echo "Only jpg and png image allowed to upload";
			}
		}


	?>


	<form action="" method="post" enctype="multipart/form-data">
		select Photograph: <input type="file" name="fupload"><br>
		<input type="submit" name="submit" value="Upload">
	</form>

</body>
</html>