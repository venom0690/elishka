<?php 
$page = 'support';
include_once('head_header_nav.php');
include_once('config.php');
?>

<!-- 🟣 Page Header Section -->
<section id="page-title-area" class="bg-light border-bottom py-5">
    <div class="container text-center">
        <h1 class="fw-bold mb-2 text-uppercase">Customer Support</h1>
        <ul class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Support</li>
        </ul>
    </div>
</section>

<!-- 🟣 Support Content Section -->
<section id="support-content" class="py-5">
    <div class="container">
        <div class="row g-5">

            <!-- Main Content -->
            <div class="col-lg-8 col-md-12">
                <article class="bg-white shadow-sm rounded-3 p-4">

                    <header class="mb-4 border-bottom pb-2">
                        <h2 class="h4 fw-semibold text-primary mb-2">We’re Here to Help!</h2>
                        <p class="text-muted">
                            Whether you have questions about your order, returns, or products — 
                            the Elleishka Bags & Clutches Support Team is just a message away.
                        </p>
                    </header>

                    <!-- Contact Options -->
                    <div class="mb-5">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa fa-envelope text-primary me-2"></i>Email Support</h5>
                        <p>
                            You can reach us anytime at:  
                            <a href="mailto:support@elleishka.in" class="fw-bold text-decoration-none text-primary">
                                support@elleishka.in
                            </a><br>
                            Our team usually responds within <strong>24–48 business hours</strong>.
                        </p>
                    </div>

                    <div class="mb-5">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa fa-phone text-primary me-2"></i>Call or WhatsApp</h5>
                        <p>
                            Prefer talking directly?  
                            Call or WhatsApp us at:  
                            <a href="tel:+919876543210" class="fw-bold text-decoration-none text-primary">
                                +91 98765 43210
                            </a><br>
                            Available <strong>Mon–Sat, 10:00 AM – 6:00 PM IST</strong>.
                        </p>
                    </div>

                    <div class="mb-5">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa fa-map-marker text-primary me-2"></i>Our Address</h5>
                        <p>
                            Elleishka Bags & Clutches<br>
                            21, Glamour Arcade, Linking Road,<br>
                            Bandra (W), Mumbai – 400050, Maharashtra, India
                        </p>
                    </div>

                    <!-- FAQ Section -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-dark mb-3"><i class="fa fa-question-circle text-primary me-2"></i>Frequently Asked Questions</h5>

                        <div class="accordion" id="faqAccordion">
                            <div class="accordion-item mb-2">
                                <h2 class="accordion-header" id="faq1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                        How can I track my order?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Once your order is shipped, you’ll receive a tracking link via email and SMS.  
                                        You can also log in to your Elleishka account and check the “My Orders” section.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item mb-2">
                                <h2 class="accordion-header" id="faq2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                        What is your return policy?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        We offer hassle-free returns within 7 or 15 days (depending on the product).  
                                        Please refer to our <a href="refunds.php" class="text-primary fw-bold">Refund & Cancellation Policy</a>.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item mb-2">
                                <h2 class="accordion-header" id="faq3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                        Do you ship internationally?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Currently, we ship across India. For international orders, please contact us at  
                                        <a href="mailto:support@elleishka.in" class="text-primary fw-bold">support@elleishka.in</a>.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="faq4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                        Can I modify or cancel my order?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Yes, if your order hasn’t been shipped yet. Contact our support team immediately via email or WhatsApp.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="text-center border-top pt-4">
                        <h5 class="fw-bold text-dark">Still need help?</h5>
                        <p class="text-muted">Our Elleishka support team is here for you — reach out anytime!</p>
                        <a href="mailto:support@elleishka.in" class="btn btn-primary">
                            <i class="fa fa-envelope me-2"></i> Email Us
                        </a>
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <aside class="col-lg-4 col-md-12">
                <div id="sidebar-area-wrap">

                    <!-- Quick Links -->
                    <div class="single-sidebar-wrap bg-white shadow-sm rounded-3 mb-4 p-4">
                        <h5 class="sidebar-title fw-bold border-bottom pb-2 mb-3">Quick Links</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="privacy-policy.php" class="text-decoration-none"><i class="fa fa-lock me-2 text-primary"></i>Privacy Policy</a></li>
                            <li class="mb-2"><a href="#refunds.php" class="text-decoration-none"><i class="fa fa-undo me-2 text-primary"></i>Refund & Cancellation Policy</a></li>
                            <li class="mb-2"><a href="#shipping.php" class="text-decoration-none"><i class="fa fa-truck me-2 text-primary"></i>Shipping Policy</a></li>
                            <li><a href="#disclaimer.php" class="text-decoration-none"><i class="fa fa-exclamation-circle me-2 text-primary"></i>Disclaimer</a></li>
                        </ul>
                    </div>

                    <!-- Live Chat Info -->
                    <div class="single-sidebar-wrap bg-white shadow-sm rounded-3 p-4">
                        <h5 class="sidebar-title fw-bold border-bottom pb-2 mb-3">Live Chat Support</h5>
                        <p class="text-muted mb-3">
                            Need instant assistance? Chat with our team directly during business hours.
                        </p>
                        <a href="#" class="btn btn-outline-primary w-100 disabled">
                            <i class="fa fa-comments me-2"></i> Live Chat (Coming Soon)
                        </a>
                        <div class="mt-3 small text-center text-muted">
                            Chat Hours: <strong>Mon–Sat, 10:00 AM – 6:00 PM</strong>
                        </div>
                    </div>

                </div>
            </aside>
        </div>
    </div>
</section>

<?php include_once('footer.php'); ?>
