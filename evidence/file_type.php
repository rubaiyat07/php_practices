<?php
// Set max file size (in bytes)
$maxFileSize = 400 * 1024; // 400 KB

// Allowed file types (MIME types)
$allowedTypes = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

// Create uploads directory if it doesn't exist
$uploadDir = 'uploads/';
if (!file_exists($uploadDir))
 {
    mkdir($uploadDir, 0755, true);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) 
    {
        echo "File upload error.";
        exit;
    }

    if ($file['size'] > $maxFileSize) 
    {
        echo "File is too large. Maximum allowed size is 400 KB.";
        exit;
    }

    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) 
    {
        echo "Invalid file type. Only PDF, Image (JPG/PNG), and Document (DOC/DOCX) files are allowed.";
        exit;
    }

    // Generate a safe filename
    $fileName = basename($file['name']);
    $fileName = preg_replace("/[^A-Za-z0-9\.\-_]/", "_", $fileName);
    $targetPath = $uploadDir . time() . "_" . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath))
     {
        echo "File uploaded successfully to: $targetPath";
    } 
    else 
    {
        echo "Failed to move uploaded file.";
    }
}
?>

<!-- HTML form -->
<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>
    <h2>Upload File</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
