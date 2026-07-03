<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    



<?php

define("MAX_AVAILABLE_TICKETS", 5);


$name = $email = $ticketType = $coupon = "";
$requestedTickets = 0;

$nameErr = $emailErr = $ticketErr = $qtyErr = "";
$couponWarning = "";
$success = "";

$price = 0;
$subtotal = 0;


function clean_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    if (empty($_POST["fullname"])) {
        $nameErr = "Attendee name is required.";
    } else {
        $name = clean_input($_POST["fullname"]);
    }

    
    if (empty($_POST["email"])) {
        $emailErr = "Email address is required.";
    } else {
        $email = clean_input($_POST["email"]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format.";
        }
    }

    
    if (empty($_POST["ticketType"])) {
        $ticketErr = "Please select a ticket tier.";
    } else {
        $ticketType = $_POST["ticketType"];
    }

    
    $requestedTickets = (int)$_POST["quantity"];

    if ($requestedTickets <= 0) {
        $qtyErr = "Must order at least 1 ticket.";
    } else {

        for ($i = 1; $i <= $requestedTickets; $i++) {

            if ($i > MAX_AVAILABLE_TICKETS) {
                $qtyErr = "Purchase blocked. Only 5 seats remaining in inventory.";
                break;
            }

        }
    }

    
    if (!empty($_POST["coupon"])) {
        $coupon = clean_input($_POST["coupon"]);
    }

    
    if (
        empty($nameErr) &&
        empty($emailErr) &&
        empty($ticketErr) &&
        empty($qtyErr)
    ) {

        
        $price = match ($ticketType) {
            "VIP" => 150,
            "General" => 75,
            "Student" => 25,
            default => 0
        };

        
        $subtotal = $price * $requestedTickets;

       
        if ($coupon === "HALFPRICE" && $ticketType != "VIP") {
            $subtotal *= 0.50;
        } elseif ($coupon === "HALFPRICE" && $ticketType == "VIP") {
            $couponWarning = " Note: The HALFPRICE discount code is not applicable to VIP tickets.";
        }

        $success = "Booking Successful!<br>";
        $success .= "Name: $name<br>";
        $success .= "Email: $email<br>";
        $success .= "Ticket: $ticketType<br>";
        $success .= "Quantity: $requestedTickets<br>";
        $success .= "Total Cost: $" . number_format($subtotal, 2);
    }
}
?>
</body>
</html>
