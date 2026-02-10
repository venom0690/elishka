<?php 
session_start();
$page = 'payment';
include_once('config.php');

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header('Location: cart.php');
    exit();
}

// -------------------- CART CALCULATION --------------------
$cart_items = [];
$subtotal = 0.00;
$shipping_total = 0.00;
$shipping_saved = 0.00;

foreach ($_SESSION['cart'] as $cid => $citem) {
    $pid = (int)$citem['id'];

    // ✅ Handle color fields (from cart.php)
    $color_name = isset($citem['color_name']) ? trim($citem['color_name']) : null;
    $color_hex  = isset($citem['color_hex']) ? trim($citem['color_hex']) : null;

    $sql = "SELECT p.id, p.name, p.price, 
                   IFNULL(p.shipping_threshold,999999) AS shipping_threshold,
                   IFNULL(p.shipping_charge,0) AS shipping_charge,
                   (SELECT image_path FROM product_images WHERE product_id=p.id LIMIT 1) AS image_path
            FROM products p WHERE p.id='$pid' LIMIT 1";
    $res = mysqli_query($coni,$sql);
    if ($res && mysqli_num_rows($res)>0){
        $row = mysqli_fetch_assoc($res);
        $qty = max(1,(int)$citem['qty']);
        $price = (float)$row['price'];
        $shipping = (float)$row['shipping_charge'];
        $threshold = (float)$row['shipping_threshold'];
        $line_total = $price * $qty;

        // ✅ free-shipping check
        if ($price > $threshold){
            $ship_cost = 0;
            $shipping_saved += $shipping * $qty;
        } else {
            $ship_cost = $shipping * $qty;
        }

        $cart_items[] = [
            'id'=>$row['id'],
            'name'=>$row['name'],
            'price'=>$price,
            'qty'=>$qty,
            'shipping'=>$ship_cost,
            'threshold'=>$threshold,
            'image'=>!empty($row['image_path'])?$row['image_path']:'assets/img/no-image.png',
            'line_total'=>$line_total,
            'color_name'=>$color_name,
            'color_hex'=>$color_hex
        ];

        $subtotal += $line_total;
        $shipping_total += $ship_cost;
    } else {
        unset($_SESSION['cart'][$cid]);
    }
}

$total = $subtotal + $shipping_total;

include_once('head_nav.php');
?>

<!--== Page Title ==-->
<div id="page-title-area">
  <div class="container text-center">
    <h1>Checkout & Payments</h1>
    <ul class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li><a href="cart.php">Cart</a></li>
      <li class="active">Checkout</li>
    </ul>
  </div>
</div>

<!--== Page Content ==-->
<div id="page-content-wrapper" class="p-9">
  <div class="container">

    <!-- 🟢 Returning Customer Login -->
    <div class="checkoutaccordion mb-4" id="checkOutAccordion">
      <div class="card">
        <h3>
          Returning Customer? 
          <span id="returningToggle" style="cursor:pointer;color:#007bff;">Click Here To Login</span>
        </h3>
        <div id="logInaccordion" class="collapse">
          <div class="card-body">
            <p>Enter your registered email & password. We’ll auto-fill your billing details.</p>
            <div class="login-reg-form-wrap">
              <form id="checkoutLoginForm">
                <div class="row">
                  <div class="col-md-6">
                    <div class="single-input-item">
                      <input type="email" id="login_email" name="email" placeholder="Email" required/>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="single-input-item">
                      <input type="password" id="login_password" name="password" placeholder="Password" required/>
                    </div>
                  </div>
                </div>
                <div class="single-input-item">
                  <button type="submit" class="btn-login">Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Billing -->
      <div class="col-lg-6">
        <div class="checkout-billing-details-wrap">
          <h2>Billing Details</h2>
          <form id="checkoutBillingForm">
            <div class="row">
              <div class="col-md-6 single-input-item">
                <label class="required">First Name</label>
                <input type="text" name="f_name" id="f_name" required>
              </div>
              <div class="col-md-6 single-input-item">
                <label class="required">Last Name</label>
                <input type="text" name="l_name" id="l_name" required>
              </div>
            </div>
            <div class="single-input-item">
              <label class="required">Email</label>
              <input type="email" name="email" id="email" required>
            </div>
            <div class="single-input-item">
              <label class="required">Phone</label>
              <input type="text" name="phone" id="phone" required>
            </div>
            <div class="single-input-item">
              <label class="required">Street Address</label>
              <input type="text" name="street1" id="street-address" required>
            </div>
            <div class="single-input-item">
              <label class="required">City</label>
              <input type="text" name="city" id="city" required>
            </div>
            <div class="single-input-item">
              <label class="required">Postcode</label>
              <input type="text" name="postcode" id="postcode" required>
            </div>

            <div class="checkout-box-wrap">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="ship_to_different" name="ship_different">
                <label class="custom-control-label" for="ship_to_different">Ship to a different address?</label>
              </div>
              <div class="ship-to-different" style="display:none;">
                <div class="single-input-item">
                  <label>Shipping Address</label>
                  <input type="text" name="ship_street1" id="ship_street1">
                </div>
                <div class="single-input-item">
                  <label>City</label>
                  <input type="text" name="ship_city" id="ship_city">
                </div>
                <div class="single-input-item">
                  <label>Postcode</label>
                  <input type="text" name="ship_postcode" id="ship_postcode">
                </div>
              </div>
            </div>
            <div class="single-input-item">
              <label>Order Note</label>
              <textarea name="ordernote" id="ordernote" rows="3"></textarea>
            </div>
          </form>
        </div>
      </div>

      <!-- Summary -->
      <div class="col-lg-6 mt-5 mt-lg-0">
        <div class="order-summary-details">
          <h2>Your Order Summary</h2>
          <div class="order-summary-content">
            <div class="order-summary-table table-responsive text-center">
              <table class="table table-bordered">
                <thead><tr><th>Products</th><th>Total</th></tr></thead>
                <tbody>
                  <?php foreach($cart_items as $it): ?>
                  <tr>
                    <td style="text-align:left;">
                      <img src="backoffice/<?php echo htmlspecialchars($it['image']); ?>" width="50" style="margin-right:5px;">
                      <strong><?php echo htmlspecialchars($it['name']); ?></strong> × <?php echo (int)$it['qty']; ?><br>
                      <!-- ✅ Show selected color with swatch -->
                      <?php if(!empty($it['color_hex'])): ?>
                        <small>
                          <strong>Color:</strong>
                          <span style="display:inline-block;width:14px;height:14px;border-radius:50%;
                                       background:<?php echo htmlspecialchars($it['color_hex']); ?>;
                                       border:1px solid #999;margin-right:4px;vertical-align:middle;"></span>
                          <?php echo htmlspecialchars($it['color_name']); ?>
                        </small><br>
                      <?php endif; ?>
                      <?php 
                      if($it['price']>$it['threshold']){
                        echo '<small style="color:green;">Free Shipping</small>';
                      }else{
                        echo '<small class="text-muted">Shipping: ₹'.number_format($it['shipping'],2).'</small>';
                      } ?>
                    </td>
                    <td>₹<?php echo number_format($it['line_total']+$it['shipping'],2); ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
                <tfoot>
                  <tr><td>Sub Total</td><td>₹<?php echo number_format($subtotal,2); ?></td></tr>
                  <tr>
                    <td>Shipping</td>
                    <td>
                      <?php 
                      if($shipping_total<=0){
                        echo '<span style="color:green;">Free</span>';
                      }else{
                        echo '₹'.number_format($shipping_total,2);
                      } ?>
                    </td>
                  </tr>
                  <tr><td><strong>Total</strong></td><td><strong>₹<?php echo number_format($total,2); ?></strong></td></tr>
                </tfoot>
              </table>
              <?php if($shipping_saved>0): ?>
                <p style="color:green;font-weight:bold;">🎉 You saved ₹<?php echo number_format($shipping_saved,2); ?> in shipping!</p>
              <?php endif; ?>
            </div>

            <!-- Payment -->
            <div class="order-payment-method">
              <form id="paymentForm">
                
                <div class="custom-control custom-radio">
                  <input type="radio" id="upi" name="paymentmethod" value="upi" class="custom-control-input">
                  <label class="custom-control-label" for="upi">UPI</label>
                </div>
                <div class="custom-control custom-radio">
                  <input type="radio" id="banktransfer" name="paymentmethod" value="debit" class="custom-control-input">
                  <label class="custom-control-label" for="banktransfer">Bank Transfer</label>
                </div>

                <div id="upi-section" style="display:none;margin-top:15px;">
                  <h6>Scan this QR to pay via UPI</h6>
                  <img src="assets/img/elleishkaQR_Code.jpeg" style="max-width:250px;">
                  <div class="mt-2">
                    <label>Transaction ID</label><input type="text" name="upi_txn" class="form-control">
                    <label>Date</label><input type="date" name="upi_date" class="form-control">
                    <label>Time</label><input type="time" name="upi_time" class="form-control">
                  </div>
                </div>

                <div id="bank-section" style="display:none;margin-top:15px;">
                  <h6>Bank Transfer Details</h6>
                  <p><strong>Bank:</strong> HDFC Bank<br>
                  <strong>Branch:</strong> Mahakali Caves Road, Andheri (E), Mumbai<br>
                  <strong>Account Name:</strong> Ajay Beniprasad Jain<br>
                  <strong>Account No:</strong> 05431140091319<br>
                  <strong>IFSC:</strong> HDFC0000543</p>
                  <div class="mt-2">
                    <label>Transaction ID</label><input type="text" name="bank_txn" class="form-control">
                    <label>Date</label><input type="date" name="bank_date" class="form-control">
                    <label>Time</label><input type="time" name="bank_time" class="form-control">
                  </div>
                </div>

                <div class="summary-footer-area" style="margin-top:15px;">
                 <div class="checkout-agreement mb-2" style="font-size:14px; line-height:1.5; text-align:justify;">
  <label style="display:flex; align-items:flex-start; gap:6px;">
    
    <span>
      By proceeding with this purchase, I hereby acknowledge and explicitly agree that:
      <br>• I have read, understood, and agree to be bound by the 
      <a href="terms-of-use.php" target="_blank"><i>Terms of Service</i></a>,
      <a href="privacypolicy.php" target="_blank"><i>Privacy Policy</i></a>, and
      <a href="refund-policy.php" target="_blank"><i>Refund & Cancellation Policy</i></a>.
      <br>• I provide my free, informed, and unambiguous consent to the collection, storage, and processing of my personal data in accordance with the Privacy Policy.
      <br>• I understand that by clicking “Place Order” or completing payment, this constitutes my electronic acceptance of these terms and forms a legally binding agreement between me (the purchaser) and the company.
    </span>
  </label>
</div>


                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="terms" required>
                    <label class="custom-control-label" for="terms">
                      I consent & agree to the 
                      <a href="terms-of-use.php" target="_blank">above terms & conditions of the Purchase.</a>
                    </label>
                  </div>

                  <button type="submit" class="btn-add-to-cart" id="placeOrderBtn" style="margin-top:10px;">
                    Place Order
                  </button>
                </div>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
jQuery(function($){

  $('#returningToggle').on('click', function(){
    $('#logInaccordion').slideToggle();
  });

  $('#ship_to_different').on('change',function(){
    $('.ship-to-different').toggle(this.checked);
  });

  $('#checkoutLoginForm').on('submit',function(e){
    e.preventDefault();
    $.post('ajax_login_checkout.php',$(this).serialize(),function(resp){
      if(resp.success){
        $('#f_name').val(resp.data.f_name);
        $('#l_name').val(resp.data.l_name);
        $('#email').val(resp.data.email);
        $('#phone').val(resp.data.phone);
        $('#street-address').val(resp.data.street1);
        $('#city').val(resp.data.city);
        $('#postcode').val(resp.data.postcode);
        Swal.fire('Welcome back!','Billing details loaded.','success');
      } else {
        Swal.fire('Login failed',resp.message,'error');
      }
    },'json');
  });

  $('input[name="paymentmethod"]').on('change',function(){
    $('#upi-section,#bank-section').hide();
    if(this.value==='upi') $('#upi-section').show();
    if(this.value==='debit') $('#bank-section').show();
  });

  $('#placeOrderBtn').on('click',function(e){
    e.preventDefault();
    var billingData=$('#checkoutBillingForm').serializeArray();
    var paymentMethod=$('input[name="paymentmethod"]:checked').val();
    billingData.push({name:'paymentmethod',value:paymentMethod});
    if(paymentMethod==='upi'){
      billingData.push({name:'txn_id',value:$('input[name="upi_txn"]').val()});
      billingData.push({name:'txn_date',value:$('input[name="upi_date"]').val()});
      billingData.push({name:'txn_time',value:$('input[name="upi_time"]').val()});
    }else if(paymentMethod==='debit'){
      billingData.push({name:'txn_id',value:$('input[name="bank_txn"]').val()});
      billingData.push({name:'txn_date',value:$('input[name="bank_date"]').val()});
      billingData.push({name:'txn_time',value:$('input[name="bank_time"]').val()});
    }

    Swal.fire({title:'Placing your order...',allowOutsideClick:false,didOpen:()=>Swal.showLoading()});

    $.ajax({
      url:'ajax_place_order.php',
      type:'POST',
      data:billingData,
      dataType:'json',
      success:function(resp){
        Swal.close();
        if(resp.success){
          var msg='<b>Tracking ID:</b> '+resp.tracking+
                  '<br><b>Payment:</b> '+resp.payment_mode+
                  '<br><b>Status:</b> '+resp.payment_status.toUpperCase()+
                  '<br><b>Email:</b> '+resp.user_email;
          if(resp.user_password){
            msg+='<br><b>Temporary Password:</b> '+resp.user_password;
          }
          msg+='<br><br>You will receive confirmation via email.';
          Swal.fire({
            icon:'success',
            title:'✅ Order Under Process',
            html:msg,
            confirmButtonText:'OK'
          }).then(()=>window.location='index.php');
        }else{
          Swal.fire('Error',resp.message,'error');
        }
      },
      error:function(xhr){
        Swal.close();
        Swal.fire('Server Error','<pre>'+xhr.responseText+'</pre>','error');
      }
    });
  });

});
</script>
