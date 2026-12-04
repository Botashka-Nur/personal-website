<?php
declare(strict_types=1);

require __DIR__ . '/_layout.php';
require_login();

$videos = [];
$dir = __DIR__ . '/videos';
if (is_dir($dir)) {
    foreach (scandir($dir) ?: [] as $file) {
        if (preg_match('/^[A-Za-z0-9._-]+\.mp4$/', $file)) {
            $videos[] = $file;
        }
    }
}

page_start('videos', 'Жеке бейнелер — Ақбота Нұрқасымова');
?>
      <h1 class="page-title" data-i18n="vid.h1">Көлік жүргізу бейнелері</h1>
      <p data-i18n="vid.intro">Бұл бейнелер тек жүйеге кірген қонақтарға көрсетіледі.</p>

      <?php if (!$videos): ?>
        <p data-i18n="vid.empty">Әзірге бейне жүктелмеген.</p>
      <?php else: ?>
        <div class="video-grid">
          <?php foreach ($videos as $v): ?>
            <video controls preload="none" playsinline src="/private/stream.php?f=<?= h(rawurlencode($v)) ?>"></video>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="post" action="/private/logout.php" style="margin-top:24px;">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
        <button class="btn btn-secondary" type="submit" data-i18n="vid.logout">Шығу</button>
      </form>
<?php
page_end();