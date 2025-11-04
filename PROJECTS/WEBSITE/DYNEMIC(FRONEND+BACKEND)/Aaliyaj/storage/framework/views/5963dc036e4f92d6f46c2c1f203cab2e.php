<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .checkout-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
        }
        .checkout-container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .job-details {
            margin-bottom: 30px;
            text-align: left;
        }
        .job-details p {
            margin: 10px 0;
            color: #555;
        }
        .job-details strong {
            color: #000;
        }
        #pay-btn {
            background-color: #528FF0;
            color: #fff;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        #pay-btn:hover {
            background-color: #457AC0;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="job-details">
        <p><strong>Job Title:</strong> <?php echo e($job->title); ?></p>
        <p><strong>Location:</strong> <?php echo e($job->location); ?></p>
        <p><strong>Amount:</strong> ₹<?php echo e($amount / 100); ?></p>
    </div>

    <button id="pay-btn" class="razorpay-payment-button">Pay Now</button>

    <form id="payment-form" action="<?php echo e(route('payment.verify')); ?>" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>

    <script>
        var options = {
            "key": "<?php echo e($key); ?>",
            "amount": "<?php echo e($amount); ?>",
            "currency": "INR",
            "name": "Khojmitra",
            "description": "Service Payment for <?php echo e($job->title); ?>",
            "order_id": "<?php echo e($orderId); ?>",
            "handler": function (response){
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                document.getElementById('razorpay_signature').value = response.razorpay_signature;
                document.getElementById('payment-form').submit();
            },
            "modal": {
                "ondismiss": function(){
                    window.location.href = "<?php echo e(route('checkout', $job->id)); ?>?error=payment_cancelled";
                }
            },
            "prefill": {
                "name": "<?php echo e($user->name); ?>",
                "email": "<?php echo e($user->email); ?>"
            },
            "theme": {
                "color": "#528FF0"
            }
        };
        var rzp1 = new Razorpay(options);
        document.getElementById('pay-btn').onclick = function(e){
            rzp1.open();
            e.preventDefault();
        }
    </script>
</div>

</body>
</html>
<?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/payment/checkout.blade.php ENDPATH**/ ?>