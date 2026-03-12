<?php
    if(isset($_POST['btn'])){
        $username =$_POST['username'];
        $email =$_POST['email'];
        $password =$_POST['password'];
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>User Name: <?php if(isset($username)){ echo $username;} ?></h3>
    <h3>Email : <?php if(isset($email)){ echo $email;} ?></h3>
    <h3>Password : <?php if(isset($password)){ echo $password;} ?> </h3>


    <form action="" method="post">
        <label for="">User Name</label><br>
        <input type="text" name="username" id=""><br>
        <label for="">Email</label><br>
        <input type="text" name="email" id=""><br>
        <label for="">Password</label><br>
        <input type="text" name="password" id=""><br>
        <input type="submit" name="btn" value="Login" id="">
    </form>
</body>
</html>