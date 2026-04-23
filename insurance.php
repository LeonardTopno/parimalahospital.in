<?php
$activePage = 'insurance';
$pageTitle = 'Insurance & TPA | Parimala Hospital';
$heroKicker = 'Insurance';
$heroTitle = 'Associated insurance and TPA partners';
$heroText = 'Insurance and TPA support is available through associated partners. Please confirm eligibility with the hospital desk before admission.';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <?php require __DIR__ . '/includes/page-hero.php'; ?>
    <section class="section-pad">
        <div class="container-xl">
            <div class="section-heading">
                <p class="section-kicker">Partners</p>
                <h2>Insurance companies and TPAs attached so far.</h2>
            </div>
            <div class="partner-list">
                <?php foreach ($insurancePartners as $partner): ?>
                    <span><?php echo htmlspecialchars($partner); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
