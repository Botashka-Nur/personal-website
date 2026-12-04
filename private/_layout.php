<?php
declare(strict_types=1);

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): bool
{
    $sent = (string)($_POST['csrf'] ?? '');
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

function is_logged_in(): bool
{
    return !empty($_SESSION['auth']) && $_SESSION['auth'] === true;
}

function require_login(): void
{
    start_session();
    if (!is_logged_in()) {
        header('Location: /private/login.php');
        exit;
    }
}

function page_start(string $page, string $titleDefault): void
{
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    ?>
<!DOCTYPE html>
<html lang="kk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= h($titleDefault) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body data-page="<?= h($page) ?>">
  <a class="skip-link" href="#main" data-i18n="nav.skip">Негізгі мазмұнға өту</a>

  <header class="site-header">
    <div class="header-inner">
      <a class="logo" href="/index.html" data-i18n="nav.logo">Ақбота Н.</a>
      <button class="nav-toggle" aria-expanded="false" aria-controls="site-nav" data-i18n-aria="nav.menu" aria-label="Мәзір">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>
      <nav class="site-nav" id="site-nav" aria-label="Негізгі навигация" data-i18n-aria="nav.menu">
        <ul>
          <li><a href="/index.html" data-i18n="nav.home">Басты бет</a></li>
          <li><a href="/education.html" data-i18n="nav.education">Білім</a></li>
          <li><a href="/subjects.html" data-i18n="nav.subjects">Пәндер</a></li>
          <li><a href="/achievements.html" data-i18n="nav.achievements">Жетістіктер</a></li>
          <li><a href="/interests.html" data-i18n="nav.interests">Қызығушылықтар</a></li>
          <li><a href="/projects.html" data-i18n="nav.projects">Жобалар мен дағдылар</a></li>
          <li><a href="/plans.html" data-i18n="nav.plans">Болашақ жоспарлар</a></li>
          <li><a href="/contact.html" data-i18n="nav.contact">Байланыс</a></li>
        </ul>
      </nav>
      <div class="lang-switch" role="group" data-i18n-aria="lang.label" aria-label="Тіл">
        <button type="button" data-lang="kk" aria-pressed="true">KZ</button>
        <button type="button" data-lang="ru" aria-pressed="false">RU</button>
        <button type="button" data-lang="en" aria-pressed="false">EN</button>
        <button type="button" data-lang="tr" aria-pressed="false">TR</button>
      </div>
    </div>
  </header>

  <main id="main">
    <section class="section">
<?php
}

function page_end(): void
{
    ?>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <a href="/contact.html" data-i18n="footer.contact">Байланыс және құпиялық</a>
      <a href="https://www.linkedin.com/in/akbota-nurkasymova-818264341/" target="_blank" rel="noopener noreferrer" data-i18n="footer.linkedin">LinkedIn</a>
      <span data-i18n="footer.copyright">© 2026 Ақбота Нұрқасымова</span>
    </div>
  </footer>

  <script src="/js/nav.js"></script>
  <script src="/js/i18n.js"></script>
</body>
</html>
<?php
}