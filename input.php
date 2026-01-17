<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="input.php" method="post">
    username:<br>
    <input type="text" name="username"><br>
    age:<br>
    <input type="text" name="age"><br>

    <input type="submit" name="login" value="login">
</form>
</body>
</html>

<?php

    
    if (isset($_POST["login"])) {
        $username = $_POST["username"];
        echo "Hello {$username}";

        $age = filter_input(INPUT_POST, "age", FILTER_VALIDATE_INT);

        if (empty($age)) {
            echo "That number wasn't valid";
        } else {
            echo "You are $age years old";
        }

    }





?>