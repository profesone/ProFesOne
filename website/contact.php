<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $token = (string) ($_POST['csrf'] ?? '');
    $started = (int) ($_SESSION['form_started'] ?? 0);
    $honeypot = trim((string) ($_POST['company'] ?? ''));
    $validToken = isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    $tooFast = $started === 0 || (time() - $started) < 3;

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if (!$validToken || $honeypot !== '' || $tooFast) {
        $error = 'That message was not sent. Reload the page and try again.';
    } elseif ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Add your name, a real email address, and a message.';
    } elseif (strlen($name) > 120 || strlen($message) > 4000) {
        $error = 'Keep the name under 120 characters and the message under 4000.';
    } else {
        $subject = safe_header('profesone.com: ' . $name);
        $body = "Name: {$name}\nEmail: {$email}\n\n{$message}\n";
        $headers = [
            'From: ' . safe_header($contactFrom),
            'Reply-To: ' . safe_header($email),
            'Content-Type: text/plain; charset=UTF-8',
        ];
        $sent = mail(safe_header($contactTo), $subject, $body, implode("\r\n", $headers));
        if ($sent) {
            $notice = 'Message sent. I read these at ' . $contactTo . '.';
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            $_SESSION['form_started'] = time();
        } else {
            $error = 'The server could not send mail. Write directly to ' . $contactTo . '.';
        }
    }
}

layout_start('Contact', 'Send a message to ProFesOne.');
?>
  <h1>Contact</h1>
  <p class="lede">Commissions, appearances, and questions about a comic. The form emails <?= e($contactTo) ?>. It does not publish what you write.</p>
  <?php if ($notice !== ''): ?><p class="ok"><?= e($notice) ?></p><?php endif; ?>
  <?php if ($error !== ''): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
  <?php if ($notice === ''): ?>
  <form method="post" action="contact.php">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label class="hp">Company <input name="company" tabindex="-1" autocomplete="off"></label>
    <label>Name <input name="name" required maxlength="120" value="<?= e((string) ($_POST['name'] ?? '')) ?>"></label>
    <label>Email <input name="email" type="email" required maxlength="160" value="<?= e((string) ($_POST['email'] ?? '')) ?>"></label>
    <label>Message <textarea name="message" required maxlength="4000" rows="7"><?= e((string) ($_POST['message'] ?? '')) ?></textarea></label>
    <button type="submit">Send</button>
  </form>
  <p class="muted">Or write directly: <a href="mailto:<?= e($contactTo) ?>"><?= e($contactTo) ?></a></p>
  <?php endif; ?>
<?php
layout_end();
