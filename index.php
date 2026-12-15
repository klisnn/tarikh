<?php
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Басты бет';
$stats = [];
try {
  $stats['khans'] = (int)$pdo->query("SELECT COUNT(*) FROM khans")->fetchColumn();
  $stats['battles'] = (int)$pdo->query("SELECT COUNT(*) FROM battles")->fetchColumn();
  $stats['figures'] = (int)$pdo->query("SELECT COUNT(*) FROM historical_figures")->fetchColumn();
} catch (Throwable $e) { $stats = ['khans'=>0,'battles'=>0,'figures'=>0]; }
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-shade"></div><div class="hero-content">
    <p class="eyebrow">ҰЛЫ ДАЛАНЫҢ ТАРИХИ ЖАДЫ</p>
    <h1>Қазақ тарихы —<br><em>ұлттың мәңгілік жады</em></h1>
    <p class="hero-lead">Ұлы дала өркениетінің ізімен жүріп, хандар мен батырлар дәуірін, тарихи шайқастар мен көне мұраларды таныңыз.</p>
    <div class="hero-actions"><a class="btn btn-gold" href="pages/battles.php">Тарихты зерттеу <span>↗</span></a><a class="btn btn-outline" href="pages/historical-map.php">Картаны ашу</a></div>
    <div class="hero-note">«Өткенін білмеген елдің болашағы бұлыңғыр.» <small>— тарихи танымға үндеу</small></div>
  </div>
  <div class="hero-seal">T<br><small>ҚАЗАҚ<br>ТАРИХЫ</small></div>
</section>
<section class="section intro-grid">
  <div><p class="eyebrow">ТАРИХ БЕТТЕРІНЕ САЯХАТ</p><h2>Ұлы даланың шежіресін <em>бірге ашайық</em></h2></div>
  <p class="muted">Бұл цифрлық мұрағат Қазақстан тарихының маңызды кезеңдерін, тұлғаларын және оқиғаларын бір кеңістікте жинақтайды. Әр деректі зерттеп, дереккөзін тексеріп отырыңыз.</p>
</section>
<section class="section cards-grid">
  <a class="feature-card" href="pages/khans.php"><span class="card-number">01</span><div class="feature-icon">♛</div><h3>Қазақ хандары</h3><p>Хандық билік және ел басқарған тұлғалар.</p><b>БӨЛІМДІ АШУ ↗</b></a>
  <a class="feature-card" href="pages/tribes.php"><span class="card-number">02</span><div class="feature-icon">⌘</div><h3>Қазақ рулары</h3><p>Үш жүз, ру атаулары және шежіре туралы мәлімет.</p><b>БӨЛІМДІ АШУ ↗</b></a>
  <a class="feature-card" href="pages/battles.php"><span class="card-number">03</span><div class="feature-icon">⚔</div><h3>Ұлы шайқастар</h3><p>Тарихи соғыстар мен маңызды оқиғалар картасы.</p><b>БӨЛІМДІ АШУ ↗</b></a>
  <a class="feature-card" href="pages/figures.php"><span class="card-number">04</span><div class="feature-icon">♜</div><h3>Батырлар мен тұлғалар</h3><p>Ел тарихында із қалдырған қайраткерлер.</p><b>БӨЛІМДІ АШУ ↗</b></a>
  <a class="feature-card" href="pages/historical-map.php"><span class="card-number">05</span><div class="feature-icon">✥</div><h3>Тарихи карталар</h3><p>Тарихи дәуірлер мен кеңістікке саяхат.</p><b>БӨЛІМДІ АШУ ↗</b></a>
  <a class="feature-card" href="pages/gallery.php"><span class="card-number">06</span><div class="feature-icon">▧</div><h3>Музей галереясы</h3><p>Көне карталар, жәдігерлер және тарихи көріністер.</p><b>БӨЛІМДІ АШУ ↗</b></a>
  <a class="feature-card" href="pages/videos.php"><span class="card-number">07</span><div class="feature-icon">▶</div><h3>Тарихи видеолар</h3><p>Қазақстан тарихы туралы деректі фильмдер мен бейнематериалдар.</p><b>ВИДЕОЛАРДЫ КӨРУ ↗</b></a>
</section>
<section class="quote-band"><span>❝</span><p>Тарих — халықтың жады, ал жады бар елдің рухы биік.</p><small>TARІKH · ҰЛЫ ДАЛА ШЕЖІРЕСІ</small></section>
<section class="section stats">
  <div><strong><?= $stats['khans'] ?></strong><span>ХАН ТУРАЛЫ</span></div><div><strong><?= $stats['battles'] ?></strong><span>ТАРИХИ ОҚИҒА</span></div><div><strong><?= $stats['figures'] ?></strong><span>ТАРИХИ ТҰЛҒА</span></div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>