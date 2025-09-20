<?php include 'header.php'; ?>

<div class="container">
   
    <div class="row">
        <div class="registerBox">
             <p class="registerTitle">Register</p>
            <div class="registerEle">
                <input type="text" placeholder=" Name">
            </div>
            <div class="registerEle">
                <input type="email" placeholder=" Email">
            </div>
            <div class="registerEle">
                <input type="text" placeholder=" Company">
            </div>
            <div class="registerEle">
                <input type="text" placeholder=" Country">
            </div>
            <div class="registerEle">
                <input type="password" placeholder="Password">
            </div>
            <div class="registerEle">
                <input type="password" placeholder="Confirm Password">
            </div>

            <!-- <div class="registerEle">
                <input type="checkbox" id="termsAgree">
                <label for="termsAgree">I agree to terms & Policy.</label>
            </div> -->

            <div class="registerEle">
                <button class="registerBtn">REGISTER</button>
            </div>

            <div class="registerEle">
                <p class="divider">OR</p>
            </div>

            <div class="registerEle">
                <p>Already have an account?</p>
                <a href="Sign-in.php" class="loginNow">Log in</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
