<?php
    include 'header.html';

    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php $_SERVER["PHP_SELF"]?>" method="post" autocomplete="off">
        <label> Email: </label> <br>
        <input type="text" name="username"> <br>
        <br>
        <label> Age: </label> <br>
        <input type="text" name="age"> <br>
        <br>
        <label> Password: </label> <br>
        <input type="password" name="password"> <br>
        <br>
        
        <input type="submit" value="Log in" name="submit">
    </form> 
</body>
    <!-- <script>alert("HAcked"); </script> -->
</html>

<?php

    if(isset($_POST["submit"])){

        $password = "pizza123";

        $_SESSION["email"] = $_POST["username"];
        $_SESSION["age"] = $_POST["age"];
        $_SESSION["password"] = $_POST["password"];




        // $username = filter_input(INPUT_POST, "username", FILTER_VALIDATE_EMAIL);
        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_EMAIL);

        if(!empty($username) && !empty($_SESSION["password"])){
            
            $hash = password_hash($password, PASSWORD_DEFAULT);
            echo "{$hash}";
            if(password_verify($_SESSION["password"], $hash)){
                echo "You are logged in {$username}";
                header("Location: logINOUT.php");
            }
           
        }else{
            echo "Missing credential";
        }
       

    }

    include 'footer.html';
?>