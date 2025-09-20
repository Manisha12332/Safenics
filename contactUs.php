<?php include 'header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="container form-section">
  <div class="row mb-5 text-center">
    <div class="col">
      <h2 class="contact-title">Contact Us</h2>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <form>
        <div class="row mb-2">
          <div class="col">
            <input type="text" class="form-control" placeholder="Name">
          </div>
          <div class="col">
            <input type="text" class="form-control" placeholder="email">
          </div>
        </div>
        <div class="row mb-2">
          <div class="col">
            <input type="text" class="form-control" placeholder="Phone">
          </div>
          <div class="col">
            <input type="text" class="form-control" placeholder="company Name">
          </div>
        </div>
        <div class="mb-2">
          <textarea class="form-control" rows="4" placeholder="Leave us a message..."></textarea>
        </div>

        <button type="submit" class="btn send-btn">Send message</button>
      </form>
    </div>

    <!-- Right Info Section -->
    <div class="col-md-4 mt-md-0">
      <div class="right-info">
        <h6 >Address:</h6>
        <a href="#"><i class="fas fa-map-marker-alt me-2"></i> The Cosby Kansas City MO 64105, USA</a>

        <h6 class="mt-4">Email:</h6>
        <a href="#"><i class="fas fa-envelope me-2"></i> info@thermoequipment.com</a>

        <!-- <h6 class="mt-4">Phone:</h6>
        <a href="#"><i class="fas fa-phone me-2"></i> +91 000-0000</a>

        <h6 class="mt-4">Whatsaap:</h6>
        <a href="#"><i class="fab fa-whatsapp me-2"></i> +91  000-0000</a> -->

        
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
