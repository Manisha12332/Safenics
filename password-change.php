<?php include 'header.php'; ?>
<div class="password-box">
  <h2>Change your password</h2>

  <form action="your-password-update-handler.php" method="POST">
    <input type="password" name="new_password" placeholder="New password" required>
    <input type="password" name="confirm_password" placeholder="Confirm your password" required>
    <button type="submit" class="change-btn">CHANGE PASSWORD</button>
  </form>
</div>
<div id="successToast" class="success-toast">
  <strong>✔️ Success!</strong> Password changed successfully.
  <span class="close-toast" onclick="closeSuccessToast()">×</span>
</div>
<script>
  document.querySelector('.change-btn').addEventListener('click', function (e) {
    e.preventDefault();

    // Show success toast
    const toast = document.getElementById('successToast');
    toast.style.display = 'block';

    // Auto-hide after 3 seconds
    setTimeout(() => {
      toast.style.display = 'none';
    }, 3000);
  });

  function closeSuccessToast() {
    document.getElementById('successToast').style.display = 'none';
  }
</script>


<?php include 'footer.php'; ?>