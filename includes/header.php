<?php
require_once __DIR__ . '/data.php';

$pageTitle = $pageTitle ?? 'Parimala Hospital | Multi-speciality Hospital in Bengaluru';
$pageDescription = $pageDescription ?? 'Parimala Health Care Services is a multi-speciality hospital in Bilekahalli, Bengaluru offering orthopedics, trauma care, obstetrics, gynaecology, diagnostics and round-the-clock facilities.';
$activePage = $activePage ?? 'home';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f766e">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="512x512" href="assets/images/apple-touch-icon.png">
    <link rel="manifest" href="manifest.json">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://cdn.hexahealth.com">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Hospital",
        "name": "Parimala Hospital",
        "url": "https://parimalahospital.in",
        "telephone": "+91-99860-15128",
        "email": "hospitalparimala@gmail.com",
        "sameAs": [
            "https://www.facebook.com/ParimalaHospitalBangalore/"
        ],
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "2nd Cross Road, Bilekahalli, Bannerghatta Main Road",
            "addressLocality": "Bengaluru",
            "addressRegion": "Karnataka",
            "postalCode": "560076",
            "addressCountry": "IN"
        },
        "medicalSpecialty": ["Orthopedic", "Obstetric", "Gynecologic", "Cardiologic", "Pediatric"]
    }
    </script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header fixed-top">
        <div class="top-strip d-none d-lg-block">
            <div class="container-xl d-flex justify-content-between align-items-center">
                <span><i class="bi bi-geo-alt-fill"></i> Bilekahalli, Bannerghatta Main Road, Bengaluru</span>
                <span><i class="bi bi-telephone-fill"></i> 080-26583117 / +91-99860 15128</span>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg">
            <div class="container-xl">
                <a class="navbar-brand" href="index.php" aria-label="Parimala Hospital home">
                    <span class="brand-mark brand-logo-mark">
                        <img src="assets/images/parimala-mark.png" alt="Parimala Health Care logo mark">
                    </span>
                    <span>
                        <strong>Parimala Hospital</strong>
                        <small>Health Care Services</small>
                    </span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="siteNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <?php foreach ($navigation as $key => $item): ?>
                            <li class="nav-item">
                                <a class="nav-link<?php echo $activePage === $key ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($item[1]); ?>">
                                    <?php echo htmlspecialchars($item[0]); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-primary btn-sm" href="tel:+919986015128"><i class="bi bi-telephone-outbound"></i> Call now</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
