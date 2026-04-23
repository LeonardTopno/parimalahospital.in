<?php
$activePage = 'doctors';
$pageTitle = 'Doctors & Consultants | Parimala Hospital';
$heroKicker = 'Consultants';
$heroTitle = 'Doctors at Parimala Hospital';
$heroText = 'Regular and visiting consultants across medicine, surgery, orthopedics, women care and rehabilitation.';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <?php require __DIR__ . '/includes/page-hero.php'; ?>
    <section class="section-pad">
        <div class="container-xl">
            <div class="section-heading narrow">
                <p class="section-kicker">Regular consultants</p>
                <h2>Core medical team.</h2>
            </div>
            <div class="row g-3">
                <?php foreach ($regularConsultants as $doctor): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="doctor-card">
                            <span class="avatar"><i class="bi bi-person-badge"></i></span>
                            <div>
                                <h3><?php echo htmlspecialchars($doctor[0]); ?></h3>
                                <p><?php echo htmlspecialchars($doctor[1]); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section-pad bg-soft">
        <div class="container-xl">
            <div class="section-heading narrow">
                <p class="section-kicker">Visiting consultants</p>
                <h2>Specialist support.</h2>
            </div>
            <div class="row g-3">
                <?php foreach ($visitingConsultants as $doctor): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="doctor-card">
                            <span class="avatar"><i class="bi bi-person-badge"></i></span>
                            <div>
                                <h3><?php echo htmlspecialchars($doctor[0]); ?></h3>
                                <p><?php echo htmlspecialchars($doctor[1]); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
