<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
  data-template="vertical-menu-template"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Elleishka Bags | Back Office Dashboard</title>

    <meta name="description" content="Elleishka Bags Back Office – Manage orders, inventory, payments, and customer insights." />
    <meta name="author" content="Elleishka Bags" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/efavicon.png" />
<!-- Favicon -->
  <link rel="icon" href="../assets/img/efavicon.png" type="image/x-icon"/>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icon Fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/backoffice.css" />

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>

    <!-- Config (global vars & theme options) -->
    <script src="assets/js/config.js"></script>
  </head>


  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Sidebar Menu -->
		
		
		

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="index.php" class="app-brand-link">
      <span class="app-brand-logo demo">
        <!-- Keep your SVG logo -->
        <svg width="25" viewBox="0 0 25 42" xmlns="http://www.w3.org/2000/svg"></svg>
      </span>
      <span class="app-brand-text demo menu-text fw-bolder ms-2">Elleishka BackEnd</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>
  <div class="menu-inner-shadow"></div>




<?php 

if (($page!='login') && ($fun!='login'))   {   ?>




<ul class="menu-inner py-1">

    <!-- Dashboard -->
    <li class="<?php echo ($page=='dashboard' && $fun=='dashboard') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="admin-dashboard.php" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div>Dashboard</div>
      </a>
    </li>

    <!-- Catalog Management -->
    <li class="<?php echo ($page=='catalog' || in_array($fun, ['products','categories','inventory','add'])) ? 'menu-item open active' : 'menu-item'; ?>">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-package"></i>
        <div>Product Catalog</div>
      </a>
      <ul class="menu-sub">
	  <li class="<?php echo ($fun=='categories') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="product-categories.php" class="menu-link"><div>Categories</div></a>
        </li>
     
        <li class="<?php echo ($fun=='add') ? 'menu-item active' : 'menu-item'; ?>">
         <!--  <a href="product-add.php" class="menu-link"><div>Add New Product</div></a>   --->
		 <a href="addProduct.php" class="menu-link"><div>Add New Product</div></a>
        </li>
		   <li class="<?php echo ($fun=='products') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="products-list.php" class="menu-link"><div>All Products</div></a>
        </li>
		<li class="<?php echo ($fun=='homeProd') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="products-onhome.php" class="menu-link"><div>HomePage Products</div></a>
        </li>
		<li class="<?php echo ($fun=='person') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="personalized.php" class="menu-link"><div>Personalized Requests</div></a>
        </li>
		<li class="<?php echo ($fun=='corporate') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="corporate.php" class="menu-link"><div>Corporate Requests</div></a>
        </li>
        
        <li class="<?php echo ($fun=='inventory') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="product-inventory.php" class="menu-link"><div>Inventory</div></a>
        </li>
      </ul>
    </li>

    <!-- Orders -->
    <li class="<?php echo ($page=='orders' || in_array($fun, ['all','pending','shipped','returned'])) ? 'menu-item open active' : 'menu-item'; ?>">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-cart-alt"></i>
        <div>Orders</div>
      </a>
      <ul class="menu-sub">
        <li class="<?php echo ($fun=='all') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="orders-all.php" class="menu-link"><div>All Orders</div></a>
        </li>
        <li class="<?php echo ($fun=='pending') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="orders-pending.php" class="menu-link"><div>Pending</div></a>
        </li>
        <li class="<?php echo ($fun=='shipped') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="orders-shipped.php" class="menu-link"><div>Shipped</div></a>
        </li>
        <li class="<?php echo ($fun=='returned') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="orders-returned.php" class="menu-link"><div>Returns & RMAs</div></a>
        </li>
      </ul>
    </li>
	
	
	<!-- Payments -->
<li class="<?php echo ($page=='payments' || in_array($fun, ['pall','ppending','ppaid','pfailed'])) ? 'menu-item open active' : 'menu-item'; ?>">
  <a href="javascript:void(0);" class="menu-link menu-toggle">
    <i class="menu-icon tf-icons bx bx-credit-card"></i>
    <div>Payments</div>
  </a>
  <ul class="menu-sub">
    <li class="<?php echo ($fun=='pall') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="payments-all.php" class="menu-link"><div>All Payments</div></a>
    </li>
    <li class="<?php echo ($fun=='ppending') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="payments-pending.php" class="menu-link"><div>Pending</div></a>
    </li>
    <li class="<?php echo ($fun=='ppaid') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="payments-paid.php" class="menu-link"><div>Paid</div></a>
    </li>
    <li class="<?php echo ($fun=='pfailed') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="payments-failed.php" class="menu-link"><div>Failed</div></a>
    </li>
  </ul>
</li>



    <!-- Customer Management -->
    
	<li class="<?php echo ($page == 'customers' || in_array($fun, ['list', 'profile', 'block'])) ? 'menu-item open active' : 'menu-item'; ?>">

      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-user"></i>
        <div>Customer Management</div>
      </a>
      <ul class="menu-sub">
        <li class="<?php echo ($fun=='clist') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="customers-all.php" class="menu-link"><div>List Customers</div></a>
        </li>
        <li class="<?php echo ($fun=='profile') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="#customer-view.php" class="menu-link"><div>View Customer Profile</div></a>
        </li>
        <li class="<?php echo ($fun=='block') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="customer-block.php" class="menu-link"><div>Block/Delete Customers</div></a>
        </li>
      </ul>
    </li>

  <!-- Marketing & Promotions -->
<li class="<?php echo ($page=='marketing' || in_array($fun, ['coupons','banners','emails','contact_messages'])) ? 'menu-item open active' : 'menu-item'; ?>">
  <a href="javascript:void(0);" class="menu-link menu-toggle">
    <i class="menu-icon tf-icons bx bx-chat"></i>
    <div>Marketing</div>
  </a>

  <ul class="menu-sub">
    <li class="<?php echo ($fun=='coupons') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="discounts.php" class="menu-link">
        <div>Coupons & Discounts</div>
      </a>
    </li>

    <li class="<?php echo ($fun=='banners') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="banners.php" class="menu-link">
        <div>Banners</div>
      </a>
    </li>

    <li class="<?php echo ($fun=='emails') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="emails.php" class="menu-link">
        <div>Email Campaigns</div>
      </a>
    </li>

    <!-- ✅ New: Contact Messages -->
    <li class="<?php echo ($fun=='contact_messages') ? 'menu-item active' : 'menu-item'; ?>">
      <a href="contact_messages.php" class="menu-link">
        <div>Contact Messages</div>
      </a>
    </li>
  </ul>
</li>


    <!-- Reports -->
    <li class="<?php echo ($page=='reports' || in_array($fun, ['sales','inventory','growth','fulfillment'])) ? 'menu-item open active' : 'menu-item'; ?>">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
        <div>Reports</div>
      </a>
      <ul class="menu-sub">
        <li class="<?php echo ($fun=='sales') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="#reports-sales.php" class="menu-link"><div>Sales Reports</div></a>
        </li>
        <li class="<?php echo ($fun=='inventory') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="#reports-inventory.php" class="menu-link"><div>Inventory Reports</div></a>
        </li>
        <li class="<?php echo ($fun=='growth') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="#reports-growth.php" class="menu-link"><div>Customer Growth</div></a>
        </li>
        <li class="<?php echo ($fun=='fulfillment') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="#reports-fulfillment.php" class="menu-link"><div>Order Fulfillment Reports</div></a>
        </li>
      </ul>
    </li>

    <!-- Settings -->
    <li class="<?php echo ($page=='settings' || in_array($fun, ['store','payment','shipping','users','returns','compliance'])) ? 'menu-item open active' : 'menu-item'; ?>">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-cog"></i>
        <div>Settings</div>
      </a>
      <ul class="menu-sub">
	  <li class="<?php echo ($fun=='privacy') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="privacy-policy.php" class="menu-link"><div>Privacy Policies</div></a>
        </li>
        <li class="<?php echo ($fun=='terms') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="terms-use.php" class="menu-link"><div>Terms of Use</div></a>
        </li>
		<li class="<?php echo ($fun=='returns') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="settings-returns.php" class="menu-link"><div>Return & Refunds</div></a>
        </li>
		<li class="<?php echo ($fun=='shipping') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="settings-shipping.php" class="menu-link"><div>Shipping Policies</div></a>
        </li>
        <li class="<?php echo ($fun=='compliance') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="settings-compliance.php" class="menu-link"><div>Compliance & GDPR</div></a>
        </li>
        <li class="<?php echo ($fun=='store') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="settings-store.php" class="menu-link"><div>Store Info & Policies</div></a>
        </li>
        <li class="<?php echo ($fun=='payment') ? 'menu-item active' : 'menu-item'; ?>">
          <a href="settings-payment.php" class="menu-link"><div>Payment Methods</div></a>
        </li>
      </ul>
    </li>

</ul>








<?php }   else {} ?>

</aside>
<!-- / Sidebar Menu -->
