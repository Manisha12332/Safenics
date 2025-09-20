<?php include 'header.php'; ?>

<div class="container">
  <h1 class="cartHeading">Product Cart</h1>
</div>
  <div class="cart-container">
    <div class="cart-items">

      <!-- Product Card 1 -->
      <div class="cart-card">
        <div class="product-image">
          <img src="assets/images/image3.webp" alt="Camera" />
        </div>
        <div class="product-info">
          <div class="product-title">Portable ECG Machine PECG-1000A</div>
        <div class="product-desc">Cooling Performance: -105°C</div>
           <div class="product-desc">Microbial Air Sampler</div>
          <div class="product-pricee">$125.00</div> 
          <div class="qty-controls">
            <button class="decrease">-</button>
            <span class="qty">1</span>
            <button class="increase">+</button>
          </div>
        </div>
        <div class="remove-btn"> Remove</div>
      </div>

      <!-- Product Card 2 -->
      <div class="cart-card">
        <div class="product-image">
          <img src="assets/images/image4.webp" alt="Smartwatch" />
        </div>
        <div class="product-info">
         <div class="product-title">Portable ECG Machine PECG-1000A</div>
           <div class="product-desc">Cooling Performance: -105°C</div>
           <div class="product-desc">Microbial Air Sampler</div>
          <div class="product-pricee">$80.00</div>
          <div class="qty-controls">
            <button class="decrease">-</button>
            <span class="qty">2</span>
            <button class="increase">+</button>
          </div>
        </div>
        <div class="remove-btn"> Remove</div>
      </div>

    </div>

    <!-- Cart Summary -->
    <div class="cart-summary">
      <div class="summary-row"><span>Subtotal</span><span>$250.00</span></div>
      <div class="summary-row"><span>Estimated Delivery</span><span>Free</span></div>
      <div class="summary-row"><span>Estimated Taxes</span><span>USD 10.00</span></div>
      <div class="summary-total">Total: $250.00</div>
      <button class="checkout-btn">Proceed to checkout</button>
    </div>
  </div>

  <script>
    document.querySelectorAll('.cart-card').forEach(card => {
      const qtySpan = card.querySelector('.qty');
      const decreaseBtn = card.querySelector('.decrease');
      const increaseBtn = card.querySelector('.increase');

      decreaseBtn.addEventListener('click', () => {
        let value = parseInt(qtySpan.innerText);
        if (value > 1) {
          qtySpan.innerText = value - 1;
        }
      });

      increaseBtn.addEventListener('click', () => {
        let value = parseInt(qtySpan.innerText);
        qtySpan.innerText = value + 1;
      });

      card.querySelector('.remove-btn').addEventListener('click', () => {
        card.remove();
      });
    });
  </script>

<?php include 'footer.php'; ?>
