<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>


<!-- ================= CONTACT US ================= -->
<section id="contact-us" class="contact-section py-5 ">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Contact Us</h2>

        <div class="row g-4">
            <!-- CONTACT FORM -->
            <div class="col-lg-6">
                <div class="contact-card p-4">
                    <form>
                        <div class="form-floating mb-3">
                            <select class="form-select" id="subject">
                                <option selected>General Inquiry</option>
                                <option>Project Proposal</option>
                                <option>Careers</option>
                                <option>Partnership</option>
                            </select>
                            <label for="subject">Reason for Contact</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                placeholder="Your Name"
                                required />
                            <label for="name">Full Name</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                placeholder="Email"
                                required />
                            <label for="email">Email Address</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input
                                type="tel"
                                class="form-control"
                                id="phone"
                                placeholder="Phone" />
                            <label for="phone">Contact Number</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea
                                class="form-control"
                                id="message"
                                style="height: 120px"></textarea>
                            <label for="message">Message</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Attach File (optional)</label>
                            <input class="form-control" type="file" />
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- CONTACT INFO + MAP -->
            <div class="col-lg-6">
                <div class="contact-card p-4 h-100">
                    <!-- MAP (CLICKABLE) -->
                    <div class="ratio ratio-16x9 map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.1575343438177!2d121.0330783!3d14.665492!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b720255bdc0d%3A0xf0e5933b14004823!2sDATEM%20Incorporated!5e0!3m2!1sen!2sph!4v1706960000000"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

                        <!-- CLICK → OPEN DIRECTIONS -->
                        <a
                            href="https://www.google.com/maps/dir/?api=1&destination=DATEM+Incorporated"
                            target="_blank"
                            class="map-click-overlay"
                            aria-label="Get directions to DATEM Incorporated">
                        </a>
                    </div>

                    <p><strong>DATEM Building</strong></p>
                    <p>
                        DATEM Building 99 Mindanao Avenue, Bgy. Bahay Toro Quezon City,
                        Philippines 1106
                    </p>
                    <p>📞 (+632) 8923-2836</p>
                    <p>✉️ info@datem.com</p>

                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="social-icon">FB</a>
                        <a href="#" class="social-icon">IN</a>
                        <a href="#" class="social-icon">YT</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>





<?php require __DIR__ . '/../layouts/footer.php'; ?>