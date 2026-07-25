<?php
session_start();
include("db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user'] = $user['email'];
            $_SESSION['name'] = $user['name'];

            header("Location: brewhouse-cafe.php");
            exit();

        } else {

            echo "<script>
                alert('Invalid Password');
                window.location='nlogin.html';
            </script>";
        }

    } else {

        echo "<script>
            alert('User Not Found');
            window.location='nlogin.html';
        </script>";
    }
}
?>