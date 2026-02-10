<?php
session_start();
$page = 'contact';
include_once('head_nav.php');
include_once('config.php');
?>

<!--== Page Title Area Start ==-->
<div id="page-title-area">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
        <div class="page-title-content">
          <h1>Contact Us</h1>
          <ul class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li class="active">Contact</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!--== Page Title Area End ==-->

<!--== Contact Section ==-->
<div id="page-content-wrapper" class="p-9">
  <div class="container">

    <?php
    if (isset($_SESSION['contact_msg'])) {
        echo $_SESSION['contact_msg'];
        unset($_SESSION['contact_msg']);
    }
    ?>

    <div class="row">
      <!-- Contact Info -->
      <div class="col-lg-6">
        <div class="checkout-billing-details-wrap">
          <h2>Reach Out To Us</h2>
          <div class="billing-form-wrap">
            <div class="single-input-item">
              <h6><i class="fa fa-envelope text-primary"></i> Email</h6>
              <p><a href="mailto:support@elleishka.in" class="text-dark">support@elleishka.in</a></p>
            </div>
            <div class="single-input-item">
              <h6><i class="fa fa-phone text-primary"></i> Phone / WhatsApp</h6>
              <p><a href="tel:+918591174473" class="text-dark">+91 85911 74473</a><br>Mon–Sat, 10 AM – 6 PM</p>
            </div>
            <div class="single-input-item">
              <h6><i class="fa fa-clock-o text-primary"></i> Response Time</h6>
              <p>Within 24–48 business hours</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-6 mt-5 mt-lg-0">
        <div class="order-summary-details">
          <h2>Send Us a Message</h2>
          <div class="order-summary-content">
            <form method="POST" action="contact-process.php">
              <div class="single-input-item">
                <label for="name" class="required">Full Name</label>
                <input type="text" id="name" name="name" required />
              </div>
              <div class="single-input-item">
                <label for="email" class="required">Email Address</label>
                <input type="email" id="email" name="email" required />
              </div>
              <div class="single-input-item">
                <label for="phone" class="required">Phone Number</label>
                <input type="text" id="phone" name="phone" required />
              </div>
              <div class="single-input-item">
                <label for="message" class="required">Message</label>
                <textarea id="message" name="message" rows="5" required></textarea>
              </div>
              <div class="summary-footer-area" style="margin-top:15px;">
                <button type="submit" class="btn-add-to-cart" style="margin-top:10px;">
                  <i class="fa fa-paper-plane"></i> Send Message
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>
