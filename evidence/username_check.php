<?php
// Define variables for error and success messages
$errorMessage = "";
$successMessage = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    // Get the entered username and password
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // File to check for existing users
    $file = 'user.txt';

    // Check if file exists
    if (file_exists($file))
     {
        $fileContents = file($file); // Read file into an array
        $found = false;

        // Loop through each line of the file
        foreach ($fileContents as $line) 
        {
            list($storedUsername, $storedPassword) = explode(",", trim($line)); // Split by comma
            $storedUsername = trim($storedUsername);
            $storedPassword = trim($storedPassword);

            // Check if the username matches
            if ($username == $storedUsername) 
            {
                // Check if the password matches
                if ($password == $storedPassword) 
                {
                    $successMessage = "Login successful. Welcome, $username!";
                    $found = true;
                    break;
                } 
                else 
                {
                    $errorMessage = "Incorrect password.";
                    $found = true;
                    break;
                }
            }
        }

        // If the username is not found
        if (!$found) 
        {
            $errorMessage = "Username not found.";
        }
    }
     else 
     {
        $errorMessage = "Users file not found.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login Form</h2>

    <!-- Login Form -->
    <form method="POST" action="">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>
        
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        
        <input type="submit" value="Login">
    </form>

    <?php
    // Display success or error message
    if ($successMessage) 
    {
        echo "<p style='color: green;'>$successMessage</p>";
    }

    if ($errorMessage) 
    {
        echo "<p style='color: red;'>$errorMessage</p>";
    }
    ?>
</body>
</html>
