<?php

include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM reservations WHERE id='$id'");

$row = mysqli_fetch_assoc($result);
if($row['table_type'] == 'Premium Table (₹200 Advance)'){
    $advance_fee = 200;
}else{
    $advance_fee = 100;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservation Receipt</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#1e130c,#9a8478);
    padding:30px;
}

.receipt-card{
    width:450px;
    background:#fff;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 25px 50px rgba(0,0,0,.3);
    animation:fadeIn 1s ease;
}

.receipt-header{
    background:linear-gradient(135deg,#d4af37,#f4d03f);
    padding:30px;
    text-align:center;
    color:#fff;
}

.receipt-header h1{
    font-size:30px;
}

.receipt-header p{
    margin-top:8px;
}

.receipt-body{
    padding:30px;
}

.row{
    display:flex;
    justify-content:space-between;
    margin:15px 0;
    padding-bottom:10px;
    border-bottom:1px dashed #ddd;
}

.label{
    font-weight:600;
    color:#444;
}

.value{
    color:#666;
}

.status{
    text-align:center;
    margin-top:25px;
}

.status span{
    background:#e8fff0;
    color:#0f9d58;
    padding:10px 20px;
    border-radius:30px;
    font-weight:600;
}

.download-btn{
    display:block;
    width:85%;
    margin:30px auto;
    padding:15px;
    border:none;
    border-radius:50px;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
    color:white;
    background:linear-gradient(135deg,#d4af37,#f4d03f);
    box-shadow:
        0 0 15px rgba(212,175,55,.5),
        0 0 30px rgba(212,175,55,.3);
    transition:.4s;
}

.download-btn:hover{
    transform:translateY(-4px);
    box-shadow:
        0 0 25px rgba(212,175,55,.8),
        0 0 50px rgba(212,175,55,.5);
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>
<body>

<div class="receipt-card">

    <div class="receipt-header">
        <h1>☕ Brew House Café</h1>
        <p>Reservation Receipt</p>
    </div>

    <div class="receipt-body">

        <div class="row">
            <span class="label">Booking ID</span>
            <span class="value">BH<?php echo $row['id']; ?></span>
        </div>

        <div class="row">
            <span class="label">Customer Name</span>
            <span class="value"><?php echo $row['name']; ?></span>
        </div>

        <div class="row">
            <span class="label">Date</span>
            <span class="value"><?php echo $row['booking_date']; ?></span>
        </div>

        <div class="row">
            <span class="label">Time</span>
            <span class="value"><?php echo $row['booking_time']; ?></span>
        </div>

        <div class="row">
            <span class="label">Guests</span>
            <span class="value"><?php echo $row['guests']; ?></span>
        </div>

        <div class="row">
            <span class="label">Table Type</span>
            <span class="value"><?php echo $row['table_type']; ?></span>
        </div>

        <div class="row">
            <span class="label">Advance Paid</span>
            <span class="value"><?php echo $advance_fee; ?></span>
        </div>

        <div class="status">
            <span>✅ Reservation Confirmed</span>
        </div>

       <button type="button" class="download-btn" onclick="window.print();">
    Download Receipt
</button>

    </div>

</div>

</body>
</html>