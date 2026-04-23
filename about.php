<?php
$activePage = 'about';
$pageTitle = 'About Parimala Hospital | Bengaluru';
$heroKicker = 'About';
$heroTitle = 'Parimala Health Care Services';
$heroText = 'A multi-speciality hospital established in 1998 at Bilekahalli, near IIM Bangalore.';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <?php require __DIR__ . '/includes/page-hero.php'; ?>
    <section class="section-pad">
        <div class="container-xl">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="image-panel">
                        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80" alt="Doctor speaking with patient in a hospital">
                    </div>
                </div>
                <div class="col-lg-6">
                    <p class="section-kicker">Our story</p>
                    <h2>High quality care with round-the-clock attention.</h2>
                    <p>Parimala Speciality Hospital is an ISO certified speciality hospital situated at Bilekahalli near the Indian Institute of Management Bangalore. The hospital has full-time doctors and support staff to provide personalised attention and care.</p>
                    <p>It is strategically located on Bannerghatta Road near IIM Bangalore, Apollo Hospital, HSBC, Accenture and Honeywell.</p>
                    <div class="stats-row">
                        <div><strong>1998</strong><span>Year established</span></div>
                        <div><strong>24/7</strong><span>Emergency and diagnostics</span></div>
                        <div><strong>ISO</strong><span>Certified hospital</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
