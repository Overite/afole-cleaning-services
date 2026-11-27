<?php
$cfg = require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/helpers.php';

$callUrl = 'tel:+' . $cfg['phone_intl'];
$waUrl = 'https://wa.me/' . $cfg['phone_intl'] . '?text=' . rawurlencode('Hello Afole, I found your website and would like to talk about cleaning services.');
$waAppUrl = 'https://wa.me/' . $cfg['phone_intl'] . '?text=' . rawurlencode('Hello Afole, I would like updates about the Afole Cleaning App.');

$tape = ['Residential cleaning', 'Office and commercial', 'Post-construction', 'Move-in and move-out', 'Domestic assistance', 'Specialised cleaning'];

$pillars = [
    ['Reliable', 'Dependable cleaners and solutions you can count on, home or business.'],
    ['Affordable', 'Professional cleaning that is accessible and fairly priced for everyone.'],
    ['Professional', 'A clean, healthy, organised space for comfort, productivity and well-being.'],
];

$services = [
    ['Residential cleaning', 'General home cleaning, deep cleaning, and kitchen and bathroom cleaning.'],
    ['Office and commercial cleaning', 'Professional cleaning for offices, shops, business premises and commercial facilities.'],
    ['Post-construction cleaning', 'Cleaning and preparation of newly constructed or renovated spaces.'],
    ['Move-in and move-out cleaning', 'Thorough cleaning for people moving into or out of residential and commercial properties.'],
    ['Domestic assistance', 'We connect households with domestic assistants for everyday household support.'],
    ['Specialised cleaning', 'Cleaning solutions tailored to your specific requirements.'],
];

$roles = [
    [
        'tag' => 'For customers',
        'title' => 'Customers',
        'lead' => 'Individuals, households, businesses and organisations.',
        'points' => [
            'Sign up and explore the available services',
            'Request cleaning based on your needs',
            'Find and engage reliable providers without searching endlessly',
        ],
        'color' => 'lime',
    ],
    [
        'tag' => 'For providers',
        'title' => 'Cleaning businesses',
        'lead' => 'Existing cleaning companies and independent cleaners.',
        'points' => [
            'Register and create a business profile',
            'Showcase your services',
            'Connect with potential customers and grow',
        ],
        'color' => 'white',
    ],
    [
        'tag' => 'For workers',
        'title' => 'Domestic assistants',
        'lead' => 'People offering domestic assistance services.',
        'points' => [
            'Register and create your profile',
            'Make yourself available for employment',
            'Be hired for daily, weekly or monthly engagements',
        ],
        'color' => 'leaf',
    ],
];

$iAm = ['A customer', 'A cleaning business', 'A domestic assistant', 'A business partner'];
$topics = ['Residential cleaning', 'Office or commercial cleaning', 'Post-construction cleaning', 'Move-in or move-out cleaning', 'Domestic assistance', 'Specialised cleaning', 'The Afole app', 'Something else'];

require __DIR__ . '/includes/header.php';
?>
<main id="main">

  <!-- Hero -->
  <section id="top" class="hero">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-7 reveal">
          <span class="pill"><i></i> Lagos, Nigeria &middot; App coming soon</span>
          <h1 class="mt-3">Making cleanliness <em>easier,</em> one space at a time.</h1>
          <p class="hero-lead mt-4">Reliable, affordable and professional cleaning for individuals, households, businesses and organisations. We take the stress out of cleaning, so you can get on with your day.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-green btn-lg">Chat on WhatsApp</a>
            <a href="<?= e($callUrl) ?>" class="btn btn-outline-green btn-lg">Call <?= e($cfg['phone']) ?></a>
          </div>
          <p class="hero-meta mt-4">Clean Spaces. Better Living.</p>
        </div>
        <div class="col-lg-5">
          <div id="scene" class="scene" role="img" aria-label="Animated 3D phone showing the Afole cleaning app, with floating bubbles"></div>
        </div>
      </div>
    </div>
  </section>

  <div class="marquee" aria-hidden="true">
    <div class="marquee-track">
      <?php for ($r = 0; $r < 4; $r++): foreach ($tape as $t): ?>
        <span><?= e($t) ?></span><i>&#10033;</i>
      <?php endforeach; endfor; ?>
    </div>
  </div>

  <!-- About -->
  <section id="about" class="py-section">
    <div class="container">
      <div class="row g-5 align-items-start">
        <div class="col-lg-6 reveal">
          <span class="kicker">About us</span>
          <h2 class="mt-2">A cleaning and facility support company for everyone.</h2>
          <p class="text-ink-2 fs-5 mt-4">Afole General Cleaning Services is committed to providing reliable, affordable and professional cleaning solutions to individuals, households, businesses and organisations.</p>
          <p class="text-ink-2 mt-3">We understand that a clean, healthy and organised environment is essential for productivity, comfort and general well-being. Our goal is to make professional cleaning accessible, convenient and affordable for everyone, by connecting people and organisations with dependable cleaning solutions tailored to their needs.</p>
        </div>
        <div class="col-lg-6">
          <div class="pillars">
            <?php foreach ($pillars as $i => [$t, $d]): ?>
              <div class="pillar reveal" style="--d:<?= $i * 80 ?>ms" data-tilt>
                <span class="pillar-no"><?= $i + 1 ?></span>
                <div>
                  <h3><?= e($t) ?></h3>
                  <p><?= e($d) ?></p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="py-section services">
    <div class="container">
      <div class="reveal">
        <span class="kicker">Our services</span>
        <h2 class="mt-2 mb-5">Cleaning and domestic support, covered.</h2>
      </div>
      <div class="row g-3 g-lg-4">
        <?php foreach ($services as $i => [$title, $text]): ?>
          <div class="col-md-6 col-lg-4">
            <a class="svc reveal" href="#contact" style="--d:<?= ($i % 3) * 70 ?>ms" data-tilt>
              <span class="svc-no"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <h3><?= e($title) ?></h3>
              <p><?= e($text) ?></p>
              <span class="go" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- App -->
  <section id="app" class="py-section app">
    <div class="container">
      <div class="row g-4 align-items-end mb-5">
        <div class="col-lg-8 reveal">
          <span class="pill pill-sun"><i></i> In development</span>
          <h2 class="mt-3">The Afole Cleaning App</h2>
          <p class="app-lead mt-3">A digital marketplace that will connect customers, cleaning businesses and domestic assistants in one convenient place, so finding reliable cleaning and household help is no longer a search.</p>
        </div>
        <div class="col-lg-4 reveal text-lg-end">
          <a href="<?= e($waAppUrl) ?>" target="_blank" rel="noopener" class="btn btn-green btn-lg">Get app updates</a>
        </div>
      </div>

      <div class="row g-3 g-lg-4">
        <?php foreach ($roles as $i => $r): ?>
          <div class="col-md-4">
            <div class="role role-<?= e($r['color']) ?> reveal" style="--d:<?= $i * 90 ?>ms" data-tilt>
              <span class="role-tag"><?= e($r['tag']) ?></span>
              <h3><?= e($r['title']) ?></h3>
              <p class="role-lead"><?= e($r['lead']) ?></p>
              <ul>
                <?php foreach ($r['points'] as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="engage reveal mt-4">
        <strong>Hire a domestic assistant for</strong>
        <span>Daily</span><span>Weekly</span><span>Monthly</span>
        <em>engagements, based on your needs and schedule.</em>
      </div>
    </div>
  </section>

  <!-- Vision and mission -->
  <section id="vision" class="py-section">
    <div class="container">
      <div class="row g-3 g-lg-4">
        <div class="col-lg-6">
          <div class="vm reveal" data-tilt>
            <span class="kicker">Our vision</span>
            <p>To become a leading cleaning and domestic support service brand in Nigeria, using technology to make professional cleaning and household assistance accessible, reliable and convenient.</p>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="vm vm-alt reveal" style="--d:90ms" data-tilt>
            <span class="kicker">Our mission</span>
            <p>To provide affordable and dependable cleaning solutions while creating opportunities for cleaning businesses and domestic workers through innovation, technology and service excellence.</p>
          </div>
        </div>
      </div>
      <div class="commit reveal mt-5">
        <span class="kicker">Our commitment</span>
        <p class="statement mt-3">Everyone deserves a clean and healthy environment. We are building a service ecosystem that promotes <mark>convenience, professionalism, employment opportunities</mark> and customer satisfaction.</p>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-section contact">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-5 reveal">
          <span class="kicker kicker-light">Contact us</span>
          <h2 class="mt-2">Let's make your space easier.</h2>
          <p class="contact-lead mt-3">For cleaning enquiries, business partnerships and platform registration updates, reach us on our official channels.</p>
          <div class="phones mt-4">
            <a class="big-phone" href="<?= e($callUrl) ?>"><?= e($cfg['phone']) ?></a>
            <a class="big-phone" href="tel:+<?= e($cfg['phone2_intl']) ?>"><?= e($cfg['phone2']) ?></a>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <a class="btn btn-green" href="<?= e($waUrl) ?>" target="_blank" rel="noopener">WhatsApp us</a>
          </div>
          <dl class="facts mt-4">
            <div><dt>Company</dt><dd><?= e($cfg['name']) ?></dd></div>
            <div><dt>Location</dt><dd><?= e($cfg['city']) ?></dd></div>
            <div><dt>Phone / WhatsApp</dt><dd><?= e($cfg['phone']) ?> &middot; <?= e($cfg['phone2']) ?></dd></div>
            <div><dt>Social media</dt><dd>@<?= e($cfg['social']) ?></dd></div>
          </dl>
        </div>

        <div class="col-lg-7 reveal" style="--d:100ms">
          <form class="enquiry" id="enquiry" novalidate>
            <h3>Send an enquiry on WhatsApp</h3>
            <p class="small">This opens WhatsApp with your message ready to send.</p>
            <div class="row g-3 mt-1">
              <div class="col-sm-6">
                <label class="form-label" for="f-name">Your name</label>
                <input class="form-control" id="f-name" name="name" maxlength="80" required autocomplete="name">
              </div>
              <div class="col-sm-6">
                <label class="form-label" for="f-who">I am</label>
                <select class="form-select" id="f-who" name="who" required>
                  <?php foreach ($iAm as $o): ?><option><?= e($o) ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="f-topic">I need help with</label>
                <select class="form-select" id="f-topic" name="topic" required>
                  <?php foreach ($topics as $o): ?><option><?= e($o) ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label" for="f-msg">Tell us about it (type of space, size, how often)</label>
                <textarea class="form-control" id="f-msg" name="message" rows="4" maxlength="1000"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-green btn-lg w-100">Continue on WhatsApp</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
