<?php
/** @var string $pageTitle @var array $branding @var string $lang @var string $dir @var callable $e @var callable $t @var callable $url @var callable $asset @var callable $crest */
$otherLang = $lang === 'ar' ? 'en' : 'ar';
?>
<!DOCTYPE html>
<html lang="<?= $e($lang) ?>" dir="<?= $e($dir) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $e($pageTitle) ?></title>
<link rel="stylesheet" href="<?= $e($asset('css/fonts.css')) ?>">
<link rel="stylesheet" href="<?= $e($asset('css/mobile-blocker.css')) ?>">
</head>
<body class="mobile-blocker-body">
<main class="mb-card">
  <div class="mb-top">
    <span class="mb-monogram"><bdi dir="ltr"><?= $e($branding['brand_mark'] ?? '12/DEC') ?></bdi></span>
    <a href="<?= $e($url('/mobile-blocked?lang=' . $otherLang)) ?>" class="mb-lang-btn"><?= $e($t('brand.switch_lang')) ?></a>
  </div>

  <div class="mb-crest">
    <?= $crest($branding['brand_mark'] ?? '12/DEC', $branding['class_year'] ?? '2026', 84) ?>
  </div>

  <h1><?= $e($t('mobile_blocker.heading')) ?></h1>
  <p><?= $e($t('mobile_blocker.body')) ?></p>

  <div class="mb-meta">
    <div>
      <span><?= $e($branding['college_' . $lang] ?? '') ?></span>
      <strong><bdi dir="ltr">1080p / 4K / 60FPS</bdi></strong>
    </div>
    <div>
      <span><?= $e($t('mobile_blocker.min_screen')) ?></span>
      <strong><bdi dir="ltr">&ge; 1024px</bdi></strong>
    </div>
  </div>

  <div class="mb-foot">
    <span><?= $e($t('mobile_blocker.event')) ?></span>
    <a href="<?= $e($url('/admin')) ?>" class="mb-admin-link"><?= $e($t('nav.admin')) ?> &rarr;</a>
  </div>
</main>
</body>
</html>
