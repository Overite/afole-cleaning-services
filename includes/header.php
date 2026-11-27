<?php /** @var array $cfg */
  $shareTitle = $cfg['name'] . ' | Making cleanliness easier';
  $shareDesc  = 'Reliable, affordable cleaning for homes, offices and organisations in Lagos, plus the Afole Cleaning App, coming soon. WhatsApp ' . $cfg['phone'] . '.';
  $shareUrl   = $cfg['site_url'];
  $shareImg   = $cfg['site_url'] . $cfg['share_image'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($cfg['name']) ?> | Lagos, Nigeria</title>
  <meta name="description" content="<?= e($shareDesc) ?>">
  <meta name="theme-color" content="#26b213">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="canonical" href="<?= e($shareUrl) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($cfg['name']) ?>">
  <meta property="og:title" content="<?= e($shareTitle) ?>">
  <meta property="og:description" content="<?= e($shareDesc) ?>">
  <meta property="og:url" content="<?= e($shareUrl) ?>">
  <meta property="og:image" content="<?= e($shareImg) ?>">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= e($cfg['name']) ?>: making cleanliness easier, one space at a time.">
  <meta property="og:locale" content="en_NG">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($shareTitle) ?>">
  <meta name="twitter:description" content="<?= e($shareDesc) ?>">
  <meta name="twitter:image" content="<?= e($shareImg) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'ProfessionalService',
      'name' => $cfg['name'],
      'slogan' => 'Making Cleanliness Easier, One Space at a Time.',
      'telephone' => ['+' . $cfg['phone_intl'], '+' . $cfg['phone2_intl']],
      'areaServed' => 'Lagos, Nigeria',
      'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Lagos', 'addressCountry' => 'NG'],
  ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>
  </script>
</head>
<body>
<a class="visually-hidden-focusable position-absolute p-3 bg-white" href="#main">Skip to content</a>

<nav class="navbar navbar-expand-lg fixed-top site-nav" id="siteNav">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
      <span class="brand-mark"><img src="assets/img/logo-mark.png" alt="Afole logo" width="34" height="44"></span>
      <span class="brand-text">Afole<small>General Cleaning Services</small></span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#app">The app</a></li>
        <li class="nav-item"><a class="nav-link" href="#vision">Vision</a></li>
        <li class="nav-item"><a class="btn btn-green" href="#contact">Get in touch</a></li>
      </ul>
    </div>
  </div>
</nav>
