<?php
$activePage = 'services';
$pageTitle = 'Services | Parimala Hospital';
$heroKicker = 'Services';
$heroTitle = 'Specialities and clinical services';
$heroText = 'Care across orthopedics, trauma, obstetrics, gynaecology, medicine, surgery and rehabilitation.';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
    <?php require __DIR__ . '/includes/page-hero.php'; ?>
    <section class="section-pad bg-soft">
        <div class="container-xl">
            <div class="row g-4">
                <?php foreach ($services as $title => $items): ?>
                    <div class="col-md-6">
                        <article class="service-card h-100">
                            <div class="service-icon"><i class="bi bi-heart-pulse"></i></div>
                            <h3><?php echo htmlspecialchars($title); ?></h3>
                            <ul>
                                <?php foreach ($items as $item): ?>
                                    <li><?php echo htmlspecialchars($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
