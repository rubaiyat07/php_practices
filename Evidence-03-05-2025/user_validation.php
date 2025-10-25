<?php

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{
    $username = $_POST['username'];

    if (strpos($username, '@') === false) 
    {
        $error = "Username must contain the '@' symbol.";
    } 
    else 
    {
        list($beforeAt, $afterAt) = explode('@', $username, 2);

        if (strlen($beforeAt) < 4 || strlen($beforeAt) > 8) 
        {
            $error = "Username must contain 4 to 8 characters.";
        } 
        else 
        {
            $success = "Username is valid!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Username Validation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9fc;
            color: #333;
            padding: 40px;
            margin: 0;
        }

        h2 {
            text-align: center;
            color: #444;
            margin-bottom: 30px;
            font-size: 2em;
        }

        .form-container {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        form input[type="text"] {
            width: 92%;
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1em;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #5a9bff;
            box-shadow: 0 0 5px rgba(90, 155, 255, 0.4);
            outline: none;
        }

        input[type="submit"] {
            background: #007bff;
            color: white;
            padding: 14px;
            font-size: 1em;
            border: none;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #357ae8;
        }

        .message-section {
            width: 100%;
            max-width: 470px;
            margin: 20px auto 0;
            text-align: center;
        }

        .message {
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            margin-top: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .error {
            background-color: #ffe2e6;
            color: #b71c1c;
        }

        .success {
            background-color: #e2f7e6;
            color: #2e7d32;
        }
    </style>
</head>
<body>

<h2>Username Validation</h2>

<div class="form-container">
    <form method="post" action="">
        <input type="text" name="username" placeholder="Enter username..." required>
        <input type="submit" value="Validate">
    </form>
</div>

<section class="message-section">
    <?php if (!empty($error)): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="message success"><?= $success ?></div>
    <?php endif; ?>
</section>

</body>
</html>
