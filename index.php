<?php
$activePage = 'home';
$pageTitle = 'Parimala Hospital | Multi-speciality Hospital in Bengaluru';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="hero-section">
        <div class="container-xl hero-content">
            <div class="row align-items-end min-vh-100">
                <div class="col-lg-8 col-xl-7">
                    <p class="eyebrow">ISO certified multi-speciality care since 1998</p>
                    <h1>Parimala Hospital</h1>
                    <p class="lead">Round-the-clock multi-speciality care in Bilekahalli, Bengaluru, with orthopedics, trauma care, obstetrics, gynaecology, diagnostics, physiotherapy and emergency support.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary btn-lg" href="contact.php"><i class="bi bi-calendar2-check"></i> Book consultation</a>
                        <a class="btn btn-light btn-lg" href="services.php"><i class="bi bi-grid-1x2"></i> View services</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="quick-contact" aria-label="Important hospital contact information">
        <div class="container-xl">
            <div class="quick-grid">
                <a href="tel:08026583117"><i class="bi bi-hospital"></i><span>Office</span><strong>080-26583117</strong></a>
                <a href="tel:08026581231"><i class="bi bi-headset"></i><span>Direct</span><strong>080-26581231</strong></a>
                <a href="mailto:hospitalparimala@gmail.com"><i class="bi bi-envelope"></i><span>Email</span><strong>hospitalparimala@gmail.com</strong></a>
                <a href="https://maps.google.com/?q=Parimala%20Hospital%20Bilekahalli%20Bannerghatta%20Main%20Road%20Bengaluru" target="_blank" rel="noopener"><i class="bi bi-map"></i><span>Location</span><strong>Near IIM Bangalore</strong></a>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="container-xl">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="image-panel home-building-panel">
                        <img src="<?php echo htmlspecialchars($hospitalBuildingPhoto); ?>" alt="Exterior view of Parimala Hospital building">
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-kicker">Welcome</p>
                    <h2>Personalised care with full-time doctors and support staff.</h2>
                    <p>Parimala Health Care Services is a multi-speciality hospital established in 1998 at Bilekahalli, near IIM Bangalore. The hospital provides healthcare across medicine and surgery with personalised attention for faster recovery.</p>
                    <div class="stats-row">
                        <div><strong>1998</strong><span>Established</span></div>
                        <div><strong>24/7</strong><span>Diagnostics & emergency support</span></div>
                        <div><strong>ISO</strong><span>Certified centre</span></div>
                    </div>
                    <a class="btn btn-primary mt-4" href="about.php">About the hospital</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-soft">
        <div class="container-xl">
            <div class="section-heading">
                <p class="section-kicker">Specialities</p>
                <h2>Explore care by department.</h2>
            </div>
            <div class="row g-4">
                <?php foreach (array_slice($services, 0, 4) as $title => $items): ?>
                    <div class="col-md-6 col-xl-3">
                        <article class="service-card h-100">
                            <div class="service-icon"><i class="bi bi-heart-pulse"></i></div>
                            <h3><?php echo htmlspecialchars($title); ?></h3>
                            <p><?php echo htmlspecialchars($items[0]); ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="btn btn-primary mt-4" href="services.php">All services</a>
        </div>
    </section>

    <section class="cta-band">
        <div class="container-xl">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <h2>Need urgent care or a specialist appointment?</h2>
                    <p>Call the hospital desk for consultation timings, emergency guidance, and admission support.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-light btn-lg" href="tel:+919986015128"><i class="bi bi-telephone"></i> +91-99860 15128</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
