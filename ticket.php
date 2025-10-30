<?php
session_start();
$mail = $_SESSION['mail'];
$name = $_SESSION['name'];
$ph_no = $_SESSION['ph_no'];
$from = $_SESSION['from'];
$to = $_SESSION['to'];
$date = $_SESSION['date'];
$opt = $_SESSION['opt'];
$img = $_SESSION['img'];
$pdf = $_SESSION['pdf'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Ticket</title>
    <style>
        .ticket {
            width: 600px;
            padding: 20px;
            border: 2px solid #000;
            margin: 20px auto;
            font-family: Arial, sans-serif;
            text-align: left;
            position: relative;
        }
        .ticket img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .ticket .header {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
        .ticket .info {
            margin-top: 20px;
            font-size: 18px;
        }
        .ticket .info div {
            margin-bottom: 10px;
        }
        .ticket .footer {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="ticket">
    <div class="header">Booking Ticket</div>
    <img src="uploads/<?php echo $img; ?>" alt="Profile Photo" />
    <div class="info">
        <div><strong>Phone Number:</strong> <?php echo $ph_no; ?></div>
        <div><strong>From:</strong> <?php echo $from; ?></div>
        <div><strong>To:</strong> <?php echo $to; ?></div>
        <div><strong>Date:</strong> <?php echo $date; ?></div>
        <div><strong>Class:</strong> <?php echo $opt; ?></div>
    </div>
</div>
</body>
</html>
