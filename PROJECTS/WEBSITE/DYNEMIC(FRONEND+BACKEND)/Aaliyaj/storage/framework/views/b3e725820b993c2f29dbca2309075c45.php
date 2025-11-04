<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Forgot password Notification Email</title>
</head>
<body>
    <h1>Hello <?php echo e($mailData['user']->name); ?></h1>
    <p>Click below to change your password.</p>
    <a href="<?php echo e(route('account.resetPassword',$mailData['token'])); ?>"> Click Here</a>
    <p>Thanks</p>

</body>
</html><?php /**PATH /Users/mac/Desktop/FINAL(COMPLETED)/PROJECTS/WEBSITE/DYNEMIC(FRONEND+BACKEND)/Aaliyaj/resources/views/email/forgot-password.blade.php ENDPATH**/ ?>