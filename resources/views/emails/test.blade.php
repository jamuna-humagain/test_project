<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <h2>Hello,{{$customerName}}</h2>
    <p>Your order has been confirmed.</p>
    <p><strong>Order Number:</strong>{{$orderNumber}}</p>
    <p><strong>Order Amount:</strong>Rs.{{number_format($orderAmount,2)}}</p>
    <p>Thank you for shopping with us.</p>

</head>
<body>
    
</body>
</html>