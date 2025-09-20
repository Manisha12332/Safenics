<?php include 'header.php'; ?>

<div class="otp-container">
  <div class="otp-box">
    <h2 class="otp-title">Reset your password</h2>
    <p class="otp-info">
      A 6 digit email OTP was sent to <strong>Parul007@gmail.com</strong>. Enter that code here to proceed
    </p>

    <div class="otp-inputs">
      <input type="text" maxlength="1">
      <input type="text" maxlength="1">
      <input type="text" maxlength="1">
      <input type="text" maxlength="1">
      <input type="text" maxlength="1">
      <input type="text" maxlength="1">
    </div>

   <a href="password-change.php"> <button class="otp-btn">Verify email OTP</button></a>
    

    <p class="otp-resend">
      Didn’t get OTP? –
      <a href="#" class="resend-link">resend OTP</a> in <span class="timer">00:27</span>
    </p>
    <div class="otp-back">
  <p>Back to</p>
  <a href="Sign-in.php" class="otp-now">Login</a>
</div>

  </div>
</div>







<?php include 'footer.php'; ?>
