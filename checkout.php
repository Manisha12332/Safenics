<?php include 'header.php'; ?>

<div class="container checkout-section">
  <h2 class="checkout-title">Checkout</h2>
  <div class="row">
    
    <!-- Address Card (Left) -->
    <div class="col-md-7">
      <div class="address-box">
        <div class="address-header">
          <strong>Manisha Jaiswal</strong>
          <a href="#" class="edit-link">Edit</a>
        </div>
        <p>Sriram Nagar Kondapur, Hi-Tech City, Hyderabad Pincode - 853204</p>
        <p>+914567834</p>
      </div>
    </div>

    <!-- Order Summary Card (Right) -->
    <div class="col-md-5">
      <div class="summary-box">
        <p><strong>Subtotal (3 Items):</strong> 61,629.00</p>
        <p>Total Product Price <span class="plus">+ $1213</span></p>
        <p class="discount">Total Discounts <span class="minus">- $121</span></p>

        <p class="order-total"><strong>Order Total</strong> <span>$1001</span></p>

        <div class="success-msg">
          <i class="fa fa-check-circle"></i> Yay! Your total discount is ₹128
        </div>

        <button class="place-order-btn">Place Order</button>
      </div>
    </div>

  </div>
</div>




<?php include 'footer.php'; ?>