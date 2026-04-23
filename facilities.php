<?php
$activePage = 'facilities';
$pageTitle = 'Facilities | Parimala Hospital';
$heroKicker = 'Facilities';
$heroTitle = 'Hospital facilities and rooms';
$heroText = 'Inpatient rooms, emergency support, diagnostics, ICU, pharmacy, physiotherapy and patient support services.';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <?php require __DIR__ . '/includes/page-hero.php'; ?>
    <section class="section-pad bg-ink text-white">
        <div class="container-xl">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5">
                    <p class="section-kicker text-aqua">Facilities</p>
                    <h2>Designed for inpatient, outpatient and emergency workflows.</h2>
                    <p class="text-white-75">Facilities include diagnostics, emergency support, critical care, rehabilitation and patient support services.</p>
                </div>
                <div class="col-lg-7">
                    <div class="facility-grid">
                        <?php foreach ($facilities as $facility): ?>
                            <div><i class="bi bi-check2-circle"></i><?php echo htmlspecialchars($facility); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-pad">
        <div class="container-xl">
            <div class="section-heading">
                <p class="section-kicker">Rooms</p>
                <h2>Room and bed categories.</h2>
            </div>
            <div class="partner-list">
                <?php foreach ($roomTypes as $room): ?>
                    <span><?php echo htmlspecialchars($room); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
