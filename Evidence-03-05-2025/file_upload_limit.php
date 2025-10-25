<?php
error_reporting(0);
$message = '';
$messageClass = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $targetDir = "uploads/";

    // Create the uploads directory if it doesn't exist
    if (!is_dir($targetDir)) 
    {
        mkdir($targetDir, 0755, true);
    }

    $file = $_FILES["uploadedFile"];
    $fileName = basename($file["name"]);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx'];
    $maxSize = 400 * 1024; // 400KB

    // Validate file type
    if (!in_array($fileType, $allowedTypes)) 
    {
        $message = "Only PDF, JPG, JPEG, PNG, DOC files are allowed.";
        $messageClass = "error";
    }
    // Validate file size
    elseif ($file["size"] > $maxSize) 
    {
        $message = "File size must be less than 400KB.";
        $messageClass = "error";
    }
    // Try to upload file
    elseif (move_uploaded_file($file["tmp_name"], $targetFile)) 
    {
        $message = "File has been uploaded: " . htmlspecialchars($fileName);
        $messageClass = "success";
    } 
    else 
    {
        $message = "There was an error uploading your file.";
        $messageClass = "error";
    }
}
?>


<!-- HTML Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>File Upload</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            background-color: #fff;
            width: 30%;
            margin: 0 auto;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        input[type="file"] {
            margin-bottom: 15px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .result-box {
            width: 30%;
            margin: 20px auto 0;
            text-align: center;
        }
        .message {
            font-weight: bold;
            padding: 10px;
            border-radius: 5px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>

<h2>File Upload Form</h2>

<form action="" method="post" enctype="multipart/form-data">
    <label>Select a file to upload (PDF/Image/DOC):</label><br><br>
    <input type="file" name="uploadedFile" required><br><br>
    <input type="submit" value="Upload">
</form>

<!-- Result message -->
<?php if (!empty($message)): ?>
    <div class="result-box">
        <div class="message <?= $messageClass ?>"><?= $message ?></div>
    </div>
<?php endif; ?>

</body>
</html>








