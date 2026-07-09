<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .error {
            color: red;
        }
    </style>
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
<h1> EVENT REGISTRATION PORTAL </h1>

<p> <span class="error">*:Required</span></p>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">


<label for="fullname">fullname</label>
<input type="text"  name="fullname" value="<?php echo $name ?>">
<p><span class="error"><?php echo $nameErr ?></span></p>


<label for="email">email</label>
<input type="text" name= email value="<?php echo $email ?>"> <br>
<p><span class="error"><?php echo $emailErr ?></span></p>


<label for="tickets type"></label>
General ($75) <input type="radio" name= "ticket_type" <?php if($ticketType == "General") echo "checked" ?>>
VIP ($120) <input type="radio" name= "ticketType" <?php if($ticketType == "General") echo "checked" ?>>
STUDENTS ($50) <input type="radio" name= "ticket_type" <?php if($ticketType == "General") echo "checked" ?>>
<p><span class="error"><?php echo $ticketErr ?> </span></p> <br>


<label for="number of tickets">number of tickets</label>
<input type="number" name="quantity" value= "<?php echo $requestedTickets ?>">
<p><span><input class ="error"><?php echo $qtyErr ?></p></span>


<label for="Promo code">promo code</label>
<input type="text" name="coupon" value = <?php echo $coupon ?>>
<p><span class="error"><?php $couponWarning ?></span></p>


<input type="submit" name="submit" value= "calculate order">
<?php
echo "<h2>Your Input:<?h2>";
echo $name;
echo "<br>";
echo $email ;
echo "<br>";
echo $price ;
echo "<br>";
echo $requestedTickets;
?>

</form>
</body>
</html> 
