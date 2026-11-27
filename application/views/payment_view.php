<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICICI Payment Gateway</title>
</head>
<body>
    <h2>ICICI Payment Gateway Demo</h2>
    <form action="<?php echo base_url('payment/process_payment'); ?>" method="post">
        <button type="submit">Pay Now</button>
    </form>
</body>
</html>
