<?php
// Define allowed file types and maximum file size (400 KB)
$allowedFileTypes = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'txt'];
$maxFileSize = 400 * 1024;  // 400 KB in bytes
$uploadDir = 'uploads/'; // Directory to save uploaded files
$errorMessage = "";
$successMessage = "";

// Check if form is submitted and file is uploaded
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = $_FILES['file']['name'];
    $fileTmpName = $_FILES['file']['tmp_name'];
    $fileSize = $_FILES['file']['size'];
    $fileError = $_FILES['file']['error'];
    $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
    
    // Check for errors
    if ($fileError !== UPLOAD_ERR_OK) {
        $errorMessage = "There was an error uploading the file.";
    }
    // Check if file size exceeds the limit
    elseif ($fileSize > $maxFileSize) {
        $errorMessage = "File size exceeds the 400 KB limit.";
    }
    // Check if file type is allowed
    elseif (!in_array(strtolower($fileType), $allowedFileTypes)) {
        $errorMessage = "Invalid file type. Only PDF, Image (JPG, PNG), and Document (DOC, DOCX, TXT) files are allowed.";
    }
    // If no errors, move the uploaded file to the server directory
    else {
        $newFileName = uniqid('', true) . '.' . $fileType;
        $uploadPath = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpName, $uploadPath)) {
            $successMessage = "File uploaded successfully!";
        } else {
            $errorMessage = "Failed to upload the file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
    <h2>Upload a File</h2>

    <form method="POST" enctype="multipart/form-data">
        <label for="file">Choose file (PDF, Image, Document):</label><br>
        <input type="file" name="file" id="file" required><br><br>
        <input type="submit" value="Upload">
    </form>

    <?php
    // Display success or error message
    if ($successMessage) {
        echo "<p style='color: green;'>$successMessage</p>";
    }

    if ($errorMessage) {
        echo "<p style='color: red;'>$errorMessage</p>";
    }
    ?>
</body>
</html>
