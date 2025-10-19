<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $payment = $_POST['payment'];

    echo "<script>alert('Checkout Successful!\\nAddress: $address\\nContact: $contact\\nPayment: $payment');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Princess Touch</title>
    <link rel="stylesheet" href="checkout.css">
    <link href="https://fonts.googleapis.com/css?family=Aboreto" rel="stylesheet">
</head>
<body>

    <div class="checkout-container">
        <h2 class="checkout-title">CHECKOUT</h2>

        <form action="" method="POST">

            <!-- Address -->
            <div class="input-box">
                <label>ADDRESS:</label>
                <input type="text" name="address" value="4697 Chicago Street, Don Cornelio Subdivision, Dau Mabalacat Pampanga" readonly>
                <span class="default">DEFAULT</span>
            </div>

            <!-- Contact -->
            <div class="input-box">
                <label>CONTACT NUMBER:</label>
                <input type="text" name="contact" value="0946-133-1580" readonly>
                <span class="default">DEFAULT</span>
            </div>

            <!-- Product List -->
            <div class="product-item">
                <img src="images/Best1.png" alt="">
                <div class="details">
                    <h4>Cheirosa 62 Perfume Mist</h4>
                    <p>₱2,750.00 &nbsp;&nbsp;&nbsp; Quantity: 1</p>
                </div>
            </div>

            <div class="product-item">
                <img src="images/Best2.png" alt="">
                <div class="details">
                    <h4>Soft Pinch Dewy Liquid Blush Mini</h4>
                    <p>₱1,200.00 &nbsp;&nbsp;&nbsp; Quantity: 1</p>
                </div>
            </div>

            <div class="product-item">
                <img src="images/Best3.png" alt="">
                <div class="details">
                    <h4>Mid-Day Miracle Essence</h4>
                    <p>₱3,499.00 &nbsp;&nbsp;&nbsp; Quantity: 1</p>
                </div>
            </div>

            <!-- Payment -->
            <div class="payment-box">
                <label>Type of Payment</label>
                <div class="options">
                    <label><input type="radio" name="payment" value="Cash on Delivery" required> Cash on Delivery</label>
                    <label><input type="radio" name="payment" value="Bank Transfer"> Bank Transfer</label>
                    <label><input type="radio" name="payment" value="GCash"> GCash</label>
                </div>
            </div>

            <!-- Total -->
            <div class="total-box">
                <p>Total of Payment:</p>
                <h3>₱7,499.00</h3>
            </div>

            <button type="submit" class="checkout-btn">CHECKOUT</button>
        </form>

        <h4 class="footer-text">PRINCESS TOUCH</h4>
    </div>

</body>
</html>
