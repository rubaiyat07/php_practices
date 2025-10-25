<?php
$error = "";
$success = "";

if (isset($_POST['submit'])) {
    $inputUsername = trim($_POST['username']);

    // ফাইল থেকে ইউজারনেম লোড করা হচ্ছে
    $filename = "user.txt";

    if (file_exists($filename)) {
        $userList = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (in_array($inputUsername, $userList)) {
            $success = "Login successful! $inputUsername.";
        } else {
            $error = "Username not found!";
        }
    } else {
        $error = "User database file not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login with File Check</title>
    <style>
        body {
            background-color: #f0f0f0;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background-color: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }

        input[type="text"] 
        {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        input[type="submit"]
         {
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover 
        {
            background-color: #218838;
        }

        .message 
        {
            margin-top: 20px;
            font-size: 16px;
        }

        .success 
        {
            color: green;
        }

        .error 
        {
            color: red;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Form</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="submit" name="submit" value="Login">
    </form>

    <div class="message">
        <?php
            if ($success) 
            {
                echo "<div class='success'>$success</div>";
            } 
            elseif ($error) 
            {
                echo "<div class='error'>$error</div>";
            }
        ?>
    </div>
</div>

</body>
</html>
