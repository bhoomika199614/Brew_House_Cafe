<?php

include("db.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    // Check Email Exists

    $check = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        echo "<script>
        alert('Email already registered');
        window.location='nsingup.html';
        </script>";

        exit();
    }

    // Encrypt Password

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$hashedPassword')";

    if(mysqli_query($conn,$sql)){

        echo "<script>
        alert('Registration Successful');
        window.location='nlogin.html';
        </script>";

    }else{

        echo "<script>
        alert('Something went wrong');
        window.location='nsignup.html';
        </script>";
    }
}
?>