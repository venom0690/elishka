<?php
// checkout.php
session_start();
$page = 'payment';
include_once('config.php');

// If cart empty -> redirect to cart
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header('Location: cart.php');
    exit();
}

// Handle coupon apply/remove (simple flow)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['apply_coupon']) && !empty($_POST['coupon_code'])) {
        $code = mysqli_real_escape_string($coni, trim($_POST['coupon_code']));
        $q = "SELECT * FROM coupons WHERE code = '$code' AND status='active' AND expiry_date >= CURDATE() LIMIT 1";
        $r = mysqli_query($coni, $q);
        if ($r && mysqli_num_rows($r) > 0) {
            $_SESSION['coupon'] = mysqli_fetch_assoc($r);
            $coupon_msg = "Coupon applied.";
        } else {
            $coupon_msg = "Coupon not valid or expired.";
        }
    } elseif (isset($_POST['remove_coupon'])) {
        unset($_SESSION['coupon']);
        $coupon_msg = "Coupon removed.";
    }
}

// Prepare cart item list (pull latest product details from DB)
$cart_items = array();
$subtotal = 0.00;
$shipping_total = 0.00;

foreach ($_SESSION['cart'] as $cid => $citem) {
    // $cid is product id; $_SESSION['cart'][$cid] expected to hold fields 'id','name','price','qty','shipping','image' etc.
    $pid = (int) $cid;

    // Fetch fresh details (price, name, shipping, image) to avoid trusting client
    $sql = "SELECT p.id, p.name, p.price, p.shipping_charge,
                   (SELECT image_path FROM product_images WHERE product_id = p.id LIMIT 1) AS image_path
            FROM products p WHERE p.id = '$pid' LIMIT 1";
    $res = mysqli_query($coni, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        // Quantity from session
        $qty = isset($_SESSION['cart'][$pid]['qty']) ? (int) $_SESSION['cart'][$pid]['qty'] : 1;
        if ($qty < 1) $qty = 1;

        $price = (float) $row['price'];
        $shipping = isset($row['shipping_charge']) ? (float) $row['shipping_charge'] : 0.00;
        $line_total = $price * $qty;

        $item = array(
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $price,
            'qty' => $qty,
            'shipping' => $shipping,
            'image' => !empty($row['image_path']) ? $row['image_path'] : 'assets/img/no-image.png',
            'line_total' => $line_total
        );

        $cart_items[] = $item;
        $subtotal += $line_total;
        $shipping_total += ($shipping * $qty);

        // store shipping into session for future consistency
        $_SESSION['cart'][$pid]['shipping'] = $shipping;
        $_SESSION['cart'][$pid]['price'] = $price;
        $_SESSION['cart'][$pid]['name'] = $row['name'];
        if (!isset($_SESSION['cart'][$pid]['image'])) {
            $_SESSION['cart'][$pid]['image'] = $item['image'];
        }
    } else {
        // product removed from DB: drop from session
        unset($_SESSION['cart'][$pid]);
    }
}

// Coupon logic (if applied in session)
$discount_value = 0.00;
$applied_coupon = null;
if (isset($_SESSION['coupon']) && is_array($_SESSION['coupon'])) {
    $applied_coupon = $_SESSION['coupon'];
    $min_order = isset($applied_coupon['min_order']) ? (float)$applied_coupon['min_order'] : 0.00;
    if ($subtotal >= $min_order) {
        if ($applied_coupon['type'] === 'percentage' || strtolower($applied_coupon['type']) === 'percent') {
            $discount_value = ($subtotal * (float)$applied_coupon['discount']) / 100.0;
        } else { // assume fixed
            $discount_value = (float)$applied_coupon['discount'];
        }
    } else {
        // doesn't meet min order: no discount
        $discount_value = 0.00;
    }
}

// Totals
$pre_gst_total = max(0, $subtotal + $shipping_total - $discount_value);
$gst = 0.05 * $pre_gst_total; // 5% GST
$total = $pre_gst_total + $gst;

// include header/navigation
include_once('head_nav.php'); // change to head_nav.php if that's what you use
?>

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <h1>Checkout & Payments</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li class="active">Checkout</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Title Area End ==-->

<!--== Page Content Wrapper Start ==-->
<div id="page-content-wrapper" class="p-9">
    <div class="container">
        <!--== Checkout Page Content Area ==-->
        <div class="row">
            <div class="col-12">
                <!-- Checkout Login Coupon Accordion Start -->
                <div class="checkoutaccordion" id="checkOutAccordion">
                    <div class="card">
                        <h3>Returning Customer? <span data-toggle="collapse" data-target="#logInaccordion" style="cursor:pointer;">Click Here To Login</span></h3>

                        <div id="logInaccordion" class="collapse" data-parent="#checkOutAccordion">
                            <div class="card-body">
                                <p>If you have shopped with us before, please enter your details in the boxes below. If you are a new customer, please proceed to the Billing & Shipping section.</p>
                                <div class="login-reg-form-wrap">
                                    <form action="login-handler.php" method="post">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="single-input-item">
                                                    <input type="email" name="email" placeholder="Enter your Email" required/>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="single-input-item">
                                                    <input type="password" name="password" placeholder="Enter your Password" required/>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="single-input-item">
                                            <div class="login-reg-form-meta d-flex align-items-center justify-content-between">
                                                <div class="remember-meta">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember">
                                                        <label class="custom-control-label" for="rememberMe">Remember Me</label>
                                                    </div>
                                                </div>

                                                <a href="forgot-password.php" class="forget-pwd">Forget Password?</a>
                                            </div>
                                        </div>

                                        <div class="single-input-item">
                                            <button class="btn-login" type="submit">Login</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
    <h3>
        Have A Coupon? 
        <span data-toggle="collapse" data-target="#couponaccordion" style="cursor:pointer;">
            Click Here To Enter Your Code
        </span>
    </h3>
    <div id="couponaccordion" class="collapse" data-parent="#checkOutAccordion">
        <div class="card-body">
            <div class="cart-update-option">
                <div class="apply-coupon-wrapper">
                    
                    <?php if (!isset($_SESSION['applied_coupon'])): ?>
                        <!-- Show Apply Form if no coupon applied -->
                        <form action="checkout.php" method="post" class="d-block d-md-flex">
                            <input type="text" name="coupon_code" placeholder="Enter Your Coupon Code" required/>
                            <button type="submit" name="apply_coupon" class="btn-add-to-cart">Apply Coupon</button>
                            <?php if (isset($coupon_msg)): ?>
                                <div style="margin-left:10px; align-self:center;">
                                    <?php echo htmlspecialchars($coupon_msg); ?>
                                </div>
                            <?php endif; ?>
                        </form>
                    <?php else: ?>
                        <!-- Show Applied Coupon + Remove button -->
                        <div style="margin-top:10px;">
                            <strong>Applied:</strong> 
                            <?php echo htmlspecialchars($_SESSION['applied_coupon']['code']); ?> - 
                            <?php echo ($_SESSION['applied_coupon']['type']=='percentage' 
                                    ? (int)$_SESSION['applied_coupon']['discount'].'% off' 
                                    : '₹'.number_format($_SESSION['applied_coupon']['discount'],2)); ?>
                            <form action="checkout.php" method="post" style="display:inline;">
                                <button type="submit" name="remove_coupon" class="btn btn-link">Remove Coupon</button>
                            </form>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

					
					
                </div>
                <!-- Checkout Login Coupon Accordion End -->
            </div>
        </div>

        <div class="row">
            <!-- Checkout Billing Details -->
            <div class="col-lg-6">
                <div class="checkout-billing-details-wrap">
                    <h2>Billing Details</h2>
                    <div class="billing-form-wrap">
                        <form id="checkoutBillingForm" action="#" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="single-input-item">
                                        <label for="f_name" class="required">First Name</label>
                                        <input type="text" id="f_name" name="f_name" placeholder="First Name" required/>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="single-input-item">
                                        <label for="l_name" class="required">Last Name</label>
                                        <input type="text" id="l_name" name="l_name" placeholder="Last Name" required/>
                                    </div>
                                </div>
                            </div>

                            <div class="single-input-item">
                                <label for="email" class="required">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="Email Address" required/>
                            </div>

                            <div class="single-input-item">
                                <label for="com-name">Company Name</label>
                                <input type="text" id="com-name" name="company" placeholder="Company Name"/>
                            </div>

                            <div class="single-input-item">
                                <label for="country" class="required">Country</label>
                                <select name="country" id="country" required>
                                    <option value="">Select Country</option>
                                    <option value="India">India</option>
                                    <option value="Bangladesh">Bangladesh</option>
                                    <option value="Pakistan">Pakistan</option>
                                    <option value="England">England</option>
                                    <option value="China">China</option>
                                </select>
                            </div>

                            <div class="single-input-item">
                                <label for="street-address" class="required">Street address</label>
                                <input type="text" id="street-address" name="street1" placeholder="Street address Line 1" required/>
                            </div>

                            <div class="single-input-item">
                                <input type="text" name="street2" placeholder="Street address Line 2 (Optional)"/>
                            </div>

                            <div class="single-input-item">
                                <label for="town" class="required">Town / City</label>
                                <input type="text" id="town" name="city" placeholder="Town / City" required/>
                            </div>

                            <div class="single-input-item">
                                <label for="state">State / Division</label>
                                <input type="text" id="state" name="state" placeholder="State / Division"/>
                            </div>

                            <div class="single-input-item">
                                <label for="postcode" class="required">Postcode / ZIP</label>
                                <input type="text" id="postcode" name="postcode" placeholder="Postcode / ZIP" required/>
                            </div>

                            <div class="single-input-item">
                                <label for="phone">Phone</label>
                                <input type="text" id="phone" name="phone" placeholder="Phone" required/>
                            </div>

                            <div class="checkout-box-wrap">
                                <div class="single-input-item">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="create_pwd" name="create_account">
                                        <label class="custom-control-label" for="create_pwd">Create an account?</label>
                                    </div>
                                </div>
                                <div class="account-create single-form-row" style="display:none;">
                                    <p>Create an account by entering the information below. If you are a returning customer please login at the top of the page.</p>
                                    <div class="single-input-item">
                                        <label for="pwd" class="required">Account Password</label>
                                        <input type="password" id="pwd" name="account_password" placeholder="Account Password"/>
                                    </div>
                                </div>
                            </div>

                            <div class="checkout-box-wrap">
                                <div class="single-input-item">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="ship_to_different" name="ship_different">
                                        <label class="custom-control-label" for="ship_to_different">Ship to a different address?</label>
                                    </div>
                                </div>
                                <div class="ship-to-different single-form-row" style="display:none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="single-input-item">
                                                <label for="f_name_2" class="required">First Name</label>
                                                <input type="text" id="f_name_2" name="ship_fname" placeholder="First Name"/>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="single-input-item">
                                                <label for="l_name_2" class="required">Last Name</label>
                                                <input type="text" id="l_name_2" name="ship_lname" placeholder="Last Name"/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="single-input-item">
                                        <label for="email_2" class="required">Email Address</label>
                                        <input type="email" id="email_2" name="ship_email" placeholder="Email Address"/>
                                    </div>

                                    <div class="single-input-item">
                                        <label for="street-address_2" class="required">Street address</label>
                                        <input type="text" id="street-address_2" name="ship_street1" placeholder="Street address Line 1"/>
                                    </div>

                                    <div class="single-input-item">
                                        <input type="text" name="ship_street2" placeholder="Street address Line 2 (Optional)"/>
                                    </div>

                                    <div class="single-input-item">
                                        <label for="town_2" class="required">Town / City</label>
                                        <input type="text" id="town_2" name="ship_city" placeholder="Town / City"/>
                                    </div>

                                    <div class="single-input-item">
                                        <label for="postcode_2" class="required">Postcode / ZIP</label>
                                        <input type="text" id="postcode_2" name="ship_postcode" placeholder="Postcode / ZIP"/>
                                    </div>
                                </div>
                            </div>

                            <div class="single-input-item">
                                <label for="ordernote">Order Note</label>
                                <textarea name="ordernote" id="ordernote" cols="30" rows="3" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary Details -->
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="order-summary-details">
                    <h2>Your Order Summary</h2>
                    <div class="order-summary-content">
                        <!-- Order Summary Table -->
                        <div class="order-summary-table table-responsive text-center">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Products</th>
                                    <th>Total</th>
                                </tr>
                                </thead>

                                <tbody id="order-products-list">
                                <?php if (!empty($cart_items)): ?>
                                    <?php foreach ($cart_items as $it): ?>
                                        <tr>
                                            <td style="text-align:left;">
                                                <a href="product-detail.php?id=<?php echo (int)$it['id']; ?>"><?php echo htmlspecialchars($it['name']); ?></a>
                                                <strong> &times; <?php echo (int)$it['qty']; ?></strong>
                                            </td>
                                            <td>₹<?php echo number_format($it['line_total'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="2">No items in cart.</td></tr>
                                <?php endif; ?>
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td>Sub Total</td>
                                    <td id="summary-subtotal"><strong>₹<?php echo number_format($subtotal, 2); ?></strong></td>
                                </tr>

                                <tr>
                                    <td>Shipping</td>
                                    <td class="d-flex justify-content-center" id="summary-shipping">
                                        <ul class="shipping-type" style="list-style:none; padding:0; margin:0;">
                                            <li style="display:inline-block; margin-right:10px;">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="flatrate" name="shipping_method" class="custom-control-input" value="flat" checked>
                                                    <label class="custom-control-label" for="flatrate">Flat Rate: ₹<?php echo number_format($shipping_total, 2); ?></label>
                                                </div>
                                            </li>
                                            <li style="display:inline-block; margin-right:10px;">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="freeshipping" name="shipping_method" class="custom-control-input" value="free">
                                                    <label class="custom-control-label" for="freeshipping">Free Shipping</label>
                                                </div>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                                <?php if ($discount_value > 0): ?>
                                    <tr id="summary-discount-row">
                                        <td>Discount</td>
                                        <td>- ₹<?php echo number_format($discount_value, 2); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr id="summary-discount-row" style="display:none;">
                                        <td>Discount</td>
                                        <td>- ₹0.00</td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td>GST (5%)</td>
                                    <td id="summary-gst">₹<?php echo number_format($gst, 2); ?></td>
                                </tr>
                                <tr>
                                    <td>Total Amount</td>
                                    <td id="summary-total"><strong>₹<?php echo number_format($total, 2); ?></strong></td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Order Payment Method -->
                        <div class="order-payment-method">
                            <form id="paymentForm">
                                <div class="single-payment-method show">
                                    <div class="payment-method-name">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="cashon" name="paymentmethod" value="cash" class="custom-control-input" checked>
                                            <label class="custom-control-label" for="cashon">Cash On Delivery</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details" data-method="cash">
                                        <p>Pay with cash upon delivery.</p>
                                    </div>
                                </div>

                                <div class="single-payment-method">
                                    <div class="payment-method-name">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="directbank" name="paymentmethod" value="bank" class="custom-control-input">
                                            <label class="custom-control-label" for="directbank">Direct Bank Transfer</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details" data-method="bank">
                                        <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference.</p>
                                    </div>
                                </div>

                                <div class="single-payment-method">
                                    <div class="payment-method-name">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="cardpayment" name="paymentmethod" value="card" class="custom-control-input">
                                            <label class="custom-control-label" for="cardpayment">Credit / Debit Card</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details" data-method="card">
                                        <p>Enter card details below when you click Pay.</p>
                                    </div>
                                </div>

                                <div class="single-payment-method">
                                    <div class="payment-method-name">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="upipayment" name="paymentmethod" value="upi" class="custom-control-input">
                                            <label class="custom-control-label" for="upipayment">UPI Payment</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details" data-method="upi">
                                        <p>Enter UPI ID at payment step.</p>
                                    </div>
                                </div>

                                <div class="single-payment-method">
                                    <div class="payment-method-name">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="netbank" name="paymentmethod" value="netbank" class="custom-control-input">
                                            <label class="custom-control-label" for="netbank">Net Banking</label>
                                        </div>
                                    </div>
                                    <div class="payment-method-details" data-method="netbank">
                                        <p>Choose your bank at payment step.</p>
                                    </div>
                                </div>

                                <div class="summary-footer-area" style="margin-top:15px;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="terms" required>
                                        <label class="custom-control-label" for="terms">I have read and agree to the website <a href="terms.php">terms and conditions</a></label>
                                    </div>

                                    <button type="submit" class="btn-add-to-cart" id="placeOrderBtn" style="margin-top:10px;"> Place Order</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!--== Checkout Page Content End ==-->
    </div>
</div>
<!--== Page Content Wrapper End ==-->

<?php include_once('footer.php'); ?>

<!-- scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
jQuery(function($){
    // Toggle account create & ship to different
    $('#create_pwd').on('change', function(){ $('.account-create').toggle(this.checked); });
    $('#ship_to_different').on('change', function(){ $('.ship-to-different').toggle(this.checked); });

    // Update totals when shipping radio changes (flat vs free)
    $('input[name="shipping_method"]').on('change', function(){
        var shipping = 0;
        if ($(this).val() === 'flat') {
            shipping = <?php echo json_encode((float)$shipping_total); ?>;
        } else {
            shipping = 0;
        }
        var subtotal = parseFloat(<?php echo json_encode((float)$subtotal); ?>);
        var discount = parseFloat(<?php echo json_encode((float)$discount_value); ?>);
        var pre = Math.max(0, subtotal + shipping - discount);
        var gst = pre * 0.05;
        var total = pre + gst;

        $('#summary-shipping label').text( ($(this).val()==='flat' ? 'Flat Rate: ₹' + shipping.toFixed(2) : 'Free Shipping') );
        $('#summary-subtotal strong').text('₹' + subtotal.toFixed(2));
        $('#summary-gst').text('₹' + gst.toFixed(2));
        $('#summary-total strong').text('₹' + total.toFixed(2));
    });

    // Payment method fields injection
    $('input[name="paymentmethod"]').on('change', function(){
        // nothing here — fields injected in modal during simulated payment step
    });

    // Place Order / Simulate payment flow
    $('#paymentForm').on('submit', function(e){
        e.preventDefault();

        var method = $('input[name="paymentmethod"]:checked').val();
        var billing = $('#checkoutBillingForm').serializeArray();
        // Basic validation: ensure name, email, phone present in billing form
        var fname = $('#f_name').val(), email = $('#email').val(), phone = $('#phone').val();
        if (!fname || !email || !phone) {
            Swal.fire('Missing details','Please complete billing details before proceeding.','warning');
            return;
        }
        // Simulated payment modal
        Swal.fire({
            title: 'Processing Payment',
            html: 'Please wait — simulating ' + (method ? method.toUpperCase() : 'payment') + '...',
            didOpen: function(){
                Swal.showLoading();
            },
            allowOutsideClick: false
        });

        // simulate processing delay
        setTimeout(function(){
            Swal.close();

            // simulate different flows per method
            if (method === 'card') {
                Swal.fire({
                    title: 'Enter Card Details',
                    html:
                      '<input id="swal-cardnum" class="swal2-input" placeholder="Card Number" maxlength="19">' +
                      '<input id="swal-exp" class="swal2-input" placeholder="MM/YY">' +
                      '<input id="swal-cvv" class="swal2-input" placeholder="CVV">',
                    focusConfirm: false,
                    preConfirm: function(){
                        return {
                            cardnum: $('#swal-cardnum').val(),
                            exp: $('#swal-exp').val(),
                            cvv: $('#swal-cvv').val()
                        }
                    },
                    showCancelButton: true
                }).then(function(result){
                    if (result.isConfirmed) {
                        finishOrder();
                    }
                });
            } else if (method === 'upi') {
                Swal.fire({
                    title: 'Enter UPI ID',
                    input: 'text',
                    inputPlaceholder: 'example@upi',
                    showCancelButton: true
                }).then(function(result){
                    if (result.value) {
                        finishOrder();
                    }
                });
            } else if (method === 'netbank') {
                Swal.fire({
                    title: 'Select Bank',
                    input: 'select',
                    inputOptions: {
                        'SBI':'SBI',
                        'HDFC':'HDFC',
                        'ICICI':'ICICI',
                        'Axis':'Axis Bank'
                    },
                    inputPlaceholder: 'Select bank',
                    showCancelButton: true
                }).then(function(result){
                    if (result.value) {
                        finishOrder();
                    }
                });
            } else {
                // cash on delivery / bank transfer: immediate success (simulated)
                finishOrder();
            }

        }, 1000);

        function finishOrder(){
            // create fake tracking id
            var trackingId = 'TRK' + Math.floor(Math.random() * 900000 + 100000);

            Swal.fire({
                icon: 'success',
                title: 'Payment Successful',
                html: 'Your order has been placed.<br><strong>Tracking ID:</strong> ' + trackingId,
                confirmButtonText: 'Continue'
            }).then(function(){
                // clear cart server-side by calling a lightweight endpoint via AJAX, then redirect
                $.post('ajax_clear_cart.php', {}, function(resp){
                    // fallback: if endpoint not present, attempt client redirect anyway
                    window.location.href = 'index.php';
                }).fail(function(){
                    window.location.href = 'index.php';
                });
            });
        }
    });
});
</script>

<!-- small ajax_clear_cart.php fallback if not present: create one in project root -->
<!-- If you don't have ajax_clear_cart.php, you can create a tiny file that unsets $_SESSION['cart'] and returns JSON:
<?php
session_start();
unset($_SESSION['cart']);
echo json_encode(['ok'=>1]);
?>
-->
