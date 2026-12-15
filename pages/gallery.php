<?php
require_once __DIR__ . '/../config/khans_photos.php';
require_once __DIR__ . '/../config/figures_photos.php';
$pageTitle='Галерея';
include __DIR__ . '/../includes/header.php';
$galleryItems = [
 ['title'=>'Қазақстанның тарихи картасы','url'=>'../assets/images/kazakhstan-antique-map.png','alt'=>'Қазақстанның көне тарихи картасы'],
 ['title'=>'Керей хан','url'=>$khanVisuals['Керей хан']['url'],'alt'=>'Керей хан'],
 ['title'=>'Жәнібек хан','url'=>$khanVisuals['Жәнібек хан']['url'],'alt'=>'Жәнібек хан'],
 ['title'=>'Қасым хан','url'=>$khanVisuals['Қасым хан']['url'],'alt'=>'Қасым хан'],
 ['title'=>'Хақназар хан','url'=>$khanVisuals['Хақназар хан']['url'],'alt'=>'Хақназар хан'],
 ['title'=>'Тәуекел хан','url'=>$khanVisuals['Тәуекел хан']['url'],'alt'=>'Тәуекел хан'],
 ['title'=>'Есім хан','url'=>$khanVisuals['Есім хан']['url'],'alt'=>'Есім хан'],
 ['title'=>'Тәуке хан','url'=>$khanVisuals['Тәуке хан']['url'],'alt'=>'Тәуке хан'],
 ['title'=>'Есім хан','url'=>$khanVisuals['Есім хан']['url'],'alt'=>'Есім хан'],
 ['title'=>'Абылай хан','url'=>$khanVisuals['Абылай хан']['url'],'alt'=>'Абылай хан'],
 ['title'=>'Кенесары хан','url'=>$khanVisuals['Кенесары хан']['url'],'alt'=>'Кенесары хан'],
 ['title'=>'Қабанбай батыр','url'=>$figureVisuals['Қабанбай батыр']['url'],'alt'=>'Қабанбай батыр'],
 ['title'=>'Бөгенбай батыр','url'=>$figureVisuals['Бөгенбай батыр']['url'],'alt'=>'Бөгенбай батыр'],
 ['title'=>'Наурызбай батыр','url'=>$figureVisuals['Наурызбай батыр']['url'],'alt'=>'Наурызбай батыр'],
 ['title'=>'Райымбек батыр','url'=>$figureVisuals['Райымбек батыр']['url'],'alt'=>'Райымбек батыр'],
 ['title'=>'Қазақ жауынгерлері · тарихи иллюстрация','url'=>'https://commons.wikimedia.org/wiki/Special:FilePath/Kazakh_warriors_15th-18th_century_Kazakhstan_National_Encyclopedia.png','alt'=>'Қазақ жауынгерлерінің тарихи иллюстрациясы'],
 ['title'=>'Кенесары хан ескерткіші · Астана','url'=>'https://commons.wikimedia.org/wiki/Special:FilePath/Kenesary_monument%2C_Astana.jpg','alt'=>'Кенесары хан ескерткіші']
];
?>
<section class="page-hero"><p class="eyebrow">КӨНЕ МҰРА ІЗДЕРІ</p><h1>Тарихи галерея</h1><p>Қазақстанның тарихи картасы, хандар мен батырлардың бейнелері. Суретті басып үлкейтіп көріңіз.</p></section>
<section class="content"><p class="source-note">Бұл галереядағы пайдаланушы жіберген фотолар сайттың өз папкасында сақталған. Интернет болмаса да ашылады. Кейбір тарихи тұлғалардың бейнесі — кейінгі көркем реконструкция болуы мүмкін.</p><div class="gallery-grid gallery-real">
<?php foreach($galleryItems as $item): ?><button class="gallery-item" type="button" data-caption="<?= e($item['title']) ?>"><img src="<?= e($item['url']) ?>" alt="<?= e($item['alt']) ?>" loading="lazy"><span><?= e($item['title']) ?></span></button><?php endforeach; ?>
</div><div class="lightbox" id="galleryLightbox" aria-hidden="true"><button class="lightbox-close" type="button" aria-label="Жабу">×</button><img src="" alt=""><p></p></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
