<?php
declare(strict_types=1);

require __DIR__ . '/_layout.php';
start_session();

if (is_logged_in()) {
    header('Location: /private/videos.php');
    exit;
}

$configFile = __DIR__ . '/config.php';
$config = is_file($configFile) ? require $configFile : null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lockedUntil = (int)($_SESSION['locked_until'] ?? 0);

    if (!csrf_check()) {
        $error = 'login.error';
    } elseif ($lockedUntil > time()) {
        $error = 'login.toomany';
    } elseif (!is_array($config) || empty($config['username']) || empty($config['password_hash'])) {
        $error = 'login.error';
    } else {
        $user = (string)($_POST['username'] ?? '');
        $pass = (string)($_POST['password'] ?? '');

        // Both checks always run, so timing does not reveal which one failed.
        $userOk = hash_equals((string)$config['username'], $user);
        $passOk = password_verify($pass, (string)$config['password_hash']);

        if ($userOk && $passOk) {
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            $_SESSION['fails'] = 0;
            unset($_SESSION['locked_until']);
            header('Location: /private/videos.php');
            exit;
        }

        usleep(500000);
        $_SESSION['fails'] = (int)($_SESSION['fails'] ?? 0) + 1;
        if ($_SESSION['fails'] >= 5) {
            $_SESSION['locked_until'] = time() + 300;
            $_SESSION['fails'] = 0;
        }
        $error = 'login.error';
    }
}

page_start('login', 'Кіру — Ақбота Нұрқасымова');
?>
      <h1 class="page-title" data-i18n="login.h1">Жеке бөлімге кіру</h1>

      <?php if ($error !== null): ?>
        <p class="form-error" role="alert" data-i18n="<?= h($error) ?>">Пайдаланушы аты немесе құпия сөз қате.</p>
      <?php endif; ?>

      <form class="form" method="post" action="/private/login.php" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
        <label for="username" data-i18n="login.user">Пайдаланушы аты</label>
        <input id="username" name="username" type="text" required maxlength="64" autocomplete="username">
        <label for="password" data-i18n="login.pass">Құпия сөз</label>
        <input id="password" name="password" type="password" required maxlength="128" autocomplete="current-password">
        <button class="btn btn-primary" type="submit" data-i18n="login.submit">Кіру</button>
      </form>

      <p style="margin-top:20px;"><a href="/interests.html" data-i18n="login.back">Қызығушылықтар бетіне оралу</a></p>
<?php
page_end();