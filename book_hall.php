<?php

include("db.php");

$name = $_POST['customer_name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$date = $_POST['booking_date'];
$guests = $_POST['guests'];
$event = $_POST['event_type'];
$food = $_POST['food_package'];
$cake = $_POST['cake_package'];
$decor = $_POST['decoration'];
$request = $_POST['special_request'];
$total = $_POST['total_amount'];

$sql = "INSERT INTO hall_bookings
(
customer_name,
phone,
email,
booking_date,
guests,
event_type,
food_package,
cake_package,
decoration,
special_request,
total_amount
)
VALUES
(
'$name',
'$phone',
'$email',
'$date',
'$guests',
'$event',
'$food',
'$cake',
'$decor',
'$request',
'$total'
)";

if(mysqli_query($conn, $sql))
{
    echo "
    <script>
        alert('Mini Hall Booked Successfully!');
        window.location='book_hall.php';
    </script>
    ";
}
else
{
    echo "Error: " . mysqli_error($conn);
}

?>