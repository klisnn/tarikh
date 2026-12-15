<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/khans_photos.php';
$pageTitle='Қазақ хандары';
$rows=$pdo->query("SELECT * FROM khans ORDER BY sort_order,id")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><p class="eyebrow">ҚАЗАҚ ХАНДЫҒЫНЫҢ ТАРИХЫ</p><h1>Қазақ хандары</h1><p>Әр ханның жеке парақшасын ашып, өмірі, билік кезеңі және тарихи мұрасы туралы оқыңыз.</p></section>
<section class="content"><div class="toolbar"><input data-filter placeholder="Ханның атын іздеу..."></div><div class="data-grid">
<?php foreach($rows as $r): $visual = $khanVisuals[$r['name']] ?? null; ?>
<a class="data-card linked-card" href="khan.php?id=<?= (int)$r['id'] ?>"><div class="visual khan-visual"><?php if($visual): ?><img src="<?= e($visual['url']) ?>" alt="<?= e($r['name']) ?>" loading="lazy"><small class="image-caption"><?= e($visual['caption']) ?></small><?php elseif(!empty($r['photo_url'])): ?><img src="<?= e($r['photo_url']) ?>" alt="<?= e($r['name']) ?>" loading="lazy"><?php else: ?><span>♛</span><?php endif; ?></div><div class="body"><div class="meta"><?= e($r['reign_period'] ?: 'Билік кезеңі көрсетілмеген') ?></div><h3><?= e($r['name']) ?></h3><p><?= e($r['short_info']) ?></p><span class="small-btn">Жеке парақшаны ашу ↗</span></div></a>
<?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>