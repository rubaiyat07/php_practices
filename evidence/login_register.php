<?php
// Initialize variables
$username = "";
$message = "";

// Handle form submission
if (isset($_POST['submit'])) 
{
    $username = trim($_POST['username']);


    if (strlen($username) < 4 || strlen($username) > 8) 
    {
        $message = "<span class='error'>Username must be between 4 and 8 characters.</span>";
    } 
    elseif (strpos($username, '@') === false) 
    {
        $message = "<span class='error'>Username must contain the '@' symbol.</span>";
    } 
    else 
    {
        $message = "<span class='success'>Registration successful! $username.</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Registration Form</title>
    <style>
        body 
        {
            background: #f1f1f1;
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .form-container 
        {
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        input[type="text"] 
        {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            font-size: 16px;
            border-radius: 5px;
        }
        input[type="submit"] 
        {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover 
        {
            background-color: #218838;
        }
        .error 
        {
            color: red;
            font-weight: bold;
        }
        .success
         {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Register</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Enter username">
        <input type="submit" name="submit" value="Register">
    </form>

    <?php
    if ($message) 
    {
        echo $message;
    }
    ?>
</div>

</body>
</html>
