<?php
$activePage = 'contact';
$pageTitle = 'Contact & Booking | Parimala Hospital';
$heroKicker = 'Contact';
$heroTitle = 'Book a consultation';
$heroText = 'Call, email or send an enquiry to reach the hospital front desk.';
$messageSent = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $phone = trim((string) filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $message = trim((string) filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS));

    if ($name !== '' && $phone !== '' && $message !== '') {
        $messageSent = true;
    } else {
        $formError = 'Please enter your name, phone number and message.';
    }
}

require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <?php require __DIR__ . '/includes/page-hero.php'; ?>
    <section class="section-pad bg-soft">
        <div class="container-xl">
            <div class="row g-5">
                <div class="col-lg-5">
                    <p class="section-kicker">Hospital desk</p>
                    <h2>Talk to us for consultation timings and admission support.</h2>
                    <div class="contact-list">
                        <p><i class="bi bi-geo-alt"></i> Parimala Hospital, 2nd Cross Road, Bilekahalli, Bannerghatta Main Road, Bengaluru, Karnataka 560076</p>
                        <p><i class="bi bi-telephone"></i> 080-26583117, 080-26581231, +91-99860 15128</p>
                        <p><i class="bi bi-envelope"></i> hospitalparimala@gmail.com</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <form class="contact-form" method="post" action="contact.php">
                        <?php if ($messageSent): ?>
                            <div class="alert alert-success">Thank you. Your request has been captured. Please call the hospital for urgent assistance.</div>
                        <?php elseif ($formError !== ''): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($formError); ?></div>
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" autocomplete="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" autocomplete="tel" required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-send"></i> Send enquiry</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
