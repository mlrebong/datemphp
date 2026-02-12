<?php require __DIR__ . '/../layouts/header.php'; ?>
<?php require __DIR__ . '/../layouts/navbar.php'; ?>






<!-- ================= HERO SECTION ================= -->
<section class="about-intro parallax-section">
    <div class="parallax-bg"></div>
    <div class="about-intro-overlay">
        <div class="container">
            <h1>
                HOW DATEM BECAME ONE OF THE LEADING
                CONSTRUCTION COMPANIES IN THE PHILIPPINES
            </h1>
        </div>
    </div>
</section>

<!-- ================= ABOUT DESCRIPTION ================= -->
<section class="about-description py-5">
    <div class="container">
        <div class="about-text">
            <p>
                DATEM is one of the leading construction firms in the country,
                accredited as a Quadruple A contractor by the Philippine Contractors
                Accreditation Board (PCAB).
            </p>

            <p>
                With almost four decades of experience in the industry,
                it offers value-driven engineering services through technical expertise,
                innovation, and technology.
            </p>

            <p>
                The company pioneered the use of precast wall systems in the Philippines,
                providing faster, safer, and more cost-effective construction solutions.
            </p>
        </div>
    </div>
</section>

<!-- ================= COMPANY HISTORY ================= -->
<section class="history-section">
    <div class="container">
        <h2 class="section-title">Company History</h2>

        <div class="timeline-wrapper">
            <!-- TIMELINE TAG -->
            <div class="timeline-tag">
                <span>Our Journey</span>
            </div>

            <!-- NAV -->
            <button class="timeline-nav prev btn btn-dark rounded-circle">
                <i class="bi bi-chevron-left"></i>
            </button>

            <button class="timeline-nav next btn btn-dark rounded-circle">
                <i class="bi bi-chevron-right"></i>
            </button>

            <!-- TIMELINE -->
            <div class="timeline-scroll">
                <div class="history-card bg-66 active">
                    <div class="overlay"></div>
                    <div class="content">
                        <span class="year">1984</span>
                        <p>DATEM is founded and incorporated</p>
                        <p>
                            By Engineers Levy V. Espiritu and Morris S. Agoncillo, and
                            Architect Arnold P. De Asis.
                        </p>
                        <div class="years"></div>
                    </div>
                </div>

                <div class="history-card bg-76">
                    <div class="overlay"></div>
                    <div class="content">
                        <span class="year">1976 â€“ 1986</span>
                        <p>Industrial expansion and development.</p>
                    </div>
                </div>

                <div class="history-card bg-86">
                    <div class="overlay"></div>
                    <div class="content">
                        <span class="year">1986 â€“ 1996</span>
                        <p>Modernization and nationwide presence.</p>
                    </div>
                </div>

                <div class="history-card bg-96">
                    <div class="overlay"></div>
                    <div class="content">
                        <span class="year">1996 â€“ 2006</span>
                        <p>Regional expansion and new markets.</p>
                    </div>
                </div>

                <div class="history-card bg-06">
                    <div class="overlay"></div>
                    <div class="content">
                        <span class="year">2006 â€“ 2016</span>
                        <p>Innovation and sustainability initiatives.</p>
                    </div>
                </div>

                <div class="history-card bg-16">
                    <div class="overlay"></div>
                    <div class="content">
                        <span class="year">Future</span>
                        <p>To our bright future ðŸš€</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ================= CORE VISION ================= -->
<section class="vmv-section">
    <div class="container">
        <!-- Vision -->
        <div class="vmv-block vision">
            <span class="vmv-tag">Vision</span>
            <h2>The Preferred Partner</h2>
            <p>
                The preferred partner in
                <strong>Total Value-Engineered Construction</strong>
                through innovation and technology.
            </p>
        </div>

        <!-- Mission -->
        <div class="vmv-block mission">
            <span class="vmv-tag">Mission</span>
            <ul class="mission-list">
                <li>Deliver projects on time with the highest quality standards</li>
                <li>Provide responsible and exceptional customer experience</li>
                <li>
                    Lead as the foremost green builder through sustainable practices
                </li>
                <li>Continuously improve systems, processes, and governance</li>
                <li>
                    Promote health, safety, and well-being of people and stakeholders
                </li>
            </ul>
        </div>

        <!-- Core Values -->
        <div class="core-values">
            <h2>Core Values</h2>

            <div class="values-grid">
                <div class="value-card">
                    <h3>Integrity</h3>
                    <p>
                        We act with honesty and accountability, upholding the highest
                        professional and ethical standards in all we do.
                    </p>
                </div>

                <div class="value-card">
                    <h3>Excellence</h3>
                    <p>
                        We pursue continuous improvement, delivering superior quality in
                        projects, processes, and services.
                    </p>
                </div>

                <div class="value-card">
                    <h3>Innovation</h3>
                    <p>
                        We encourage creativity at every level, challenging ourselves to
                        deliver greater value through new ideas and technology.
                    </p>
                </div>

                <div class="value-card highlight">
                    <h3>Malasakit</h3>
                    <p>
                        We show dedication, compassion, and social responsibility toward
                        our people, our communities, and our country.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* PARALLAX SECTION */
    .parallax-section {
        position: relative;
        height: 70vh;
        /* adjust height */
        overflow: hidden;
    }

    /* BACKGROUND IMAGE */
    .parallax-bg {
        position: absolute;
        inset: 0;
        background-image: url("../../lib/AboutUs/top.jfif");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        /* 🔥 PARALLAX */
        z-index: 0;
    }

    /* DARK OVERLAY */
    .about-intro-overlay {
        position: relative;
        z-index: 1;
        height: 100%;
        background: rgba(0, 0, 0, 0.55);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .about-intro-overlay h1 {
        color: #fff;
        font-weight: 700;
        max-width: 900px;
        margin: auto;
    }

    /* MOBILE FIX (IMPORTANT) */
    @media (max-width: 768px) {
        .parallax-bg {
            background-attachment: scroll;
            /* disable parallax on mobile */
        }

        .parallax-section {
            height: 50vh;
        }
    }
</style>

<?php require __DIR__ . '/../layouts/footer.php'; ?>