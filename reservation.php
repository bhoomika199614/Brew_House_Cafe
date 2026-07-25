<?php
include("db.php");

if(isset($_POST['reserve'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = $_POST['guests'];
    $table_type = $_POST['table_type'];
    $message = mysqli_real_escape_string($conn,$_POST['message']);

   $sql = "INSERT INTO reservations
(name,email,phone,booking_date,booking_time,guests,table_type,special_request)
VALUES
('$name','$email','$phone','$date','$time','$guests','$table_type','$message')";

$result = mysqli_query($conn, $sql);

if($result){

    $last_id = mysqli_insert_id($conn);

    header("Location: receipt.php?id=".$last_id);
    exit();
}
}
?>