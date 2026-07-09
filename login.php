<?php
include"db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email=$_POST['email'];
    $password =$_POST['password'];

    $sql="SELECT * FROM students WHERE email ='$email' AND password='$password'";
    $result = $db->query($sql);

    if($result->num_rows>0){
        $_SESSION['email']=$email;
        header("location:dashboard.php");
        exit();

    }
    else {
        echo"<h2>Invalid Email or Password!</h2>";
    }
}
?>
<!DOCTYPE html>
<head>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<div class="login-box">
    <h2>Student Login</h2>

    <form action="" method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>

        <input type="password" name="password" placeholder="Password" required><br><br>

        <input type="submit" value="Login">
    </form>
</div>

</body>
</html>


