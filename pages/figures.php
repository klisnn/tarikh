<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/figures_photos.php';
$pageTitle='Тарихи тұлғалар';
$rows=$pdo->query("SELECT * FROM historical_figures ORDER BY id")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><p class="eyebrow">ЕЛ ЖАДЫНДАҒЫ ЕСІМДЕР</p><h1>Батырлар мен тарихи тұлғалар</h1><p>Ел қорғаған батырлар, билер, жыраулар және азаттық қозғалысының жетекшілері.</p></section>
<section class="content"><div class="toolbar"><input data-filter placeholder="Тұлғаны іздеу..."></div><div class="data-grid">
<?php foreach($rows as $i=>$r): $visual = $figureVisuals[$r['name']] ?? null; ?>
<article class="data-card" id="figure-<?= (int)$r['id'] ?>"><div class="visual figure-visual"><?php if($visual): ?><img src="<?= e($visual['url']) ?>" alt="<?= e($r['name']) ?>" loading="lazy"><span class="figure-photo-name"><?= e($r['name']) ?></span><?php else: ?><span>✥</span><?php endif; ?></div><div class="body"><div class="meta"><?= e($r['category']) ?></div><h3><?= e($r['name']) ?></h3><p><?= e($r['short_info']) ?></p><button class="small-btn" data-detail="fig<?= $i ?>">Өмірбаяны ↗</button><div class="detail-panel" id="fig<?= $i ?>"><h2><?= e($r['name']) ?></h2><p><?= nl2br(e($r['biography'])) ?></p><?php if($visual): ?><p class="source-note">Фото дереккөзі: <a href="<?= e($visual['source']) ?>" target="_blank" rel="noopener">сурет алынған сайт</a>.</p><?php endif; ?></div></div></article>
<?php endforeach; ?>
</div></section><?php include __DIR__ . '/../includes/footer.php'; ?>
