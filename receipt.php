<?php
$address = "4697 Chicago Street Don Cornelio Subdivision, Dau Mabalacat Pampanga";
$contact = "0946-133-1580";
$payment = "Cash on Delivery";
$name = "Miguel M. Lulu";
$date = date("F d, Y");
$total = "₱7,499.00";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Princess Touch</title>
    <link href="https://fonts.googleapis.com/css?family=Aboreto" rel="stylesheet">
    <link rel="stylesheet" href="receipt.css">
</head>
<body>

<div class="thankyou-container">
    <h2 class="title">THANK YOU FOR PURCHASING!</h2>

    <!-- Address -->
    <div class="input-box">
        <label>ADDRESS:</label>
        <input type="text" value="<?php echo $address; ?>" readonly>
    </div>

    <!-- Contact -->
    <div class="input-box">
        <label>CONTACT NUMBER:</label>
        <input type="text" value="<?php echo $contact; ?>" readonly>
    </div>

    <!-- Product 1 -->
    <div class="product-item">
        <img src="images/Best1.png" alt="">
        <div>
            <h4>Cheirosa 62 Perfume Mist</h4>
            <p>₱2,750.00 &nbsp;&nbsp;&nbsp; Quantity: 1</p>
        </div>
    </div>

    <!-- Product 2 -->
    <div class="product-item">
        <img src="images/Best2.png" alt="">
        <div>
            <h4>Soft Pinch Dewy Liquid Blush Mini</h4>
            <p>₱1,200.00 &nbsp;&nbsp;&nbsp; Quantity: 1</p>
        </div>
    </div>

    <!-- Product 3 -->
    <div class="product-item">
        <img src="images/Best3.png" alt="">
        <div>
            <h4>Mid-Day Miracle Essence</h4>
            <p>₱3,499.00 &nbsp;&nbsp;&nbsp; Quantity: 1</p>
        </div>
    </div>

    <!-- Payment Info -->
    <div class="info-row">
        <div class="info-box">
            <p><strong>Payment:</strong> <?php echo $payment; ?></p>
            <p><strong>Date of Purchase:</strong> <?php echo $date; ?></p>
        </div>
        <div class="info-box">
            <p><strong>Name:</strong> <?php echo $name; ?></p>
        </div>
    </div>

    <!-- Total -->
    <div class="total-box">
        <p><strong>Total of Payment:</strong></p>
        <h3><?php echo $total; ?></h3>
    </div>
    
    <!-- Back Button -->
    <a href="index.php" class="back-btn">BACK TO HOME</a>

    <h4 class="footer-text">PRINCESS TOUCH</h4>
</div>

</body>
</html>
