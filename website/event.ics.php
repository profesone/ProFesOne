<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
$event = $id !== '' ? find_appearance($id) : null;
if ($event === null) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Unknown appearance.\n";
    exit;
}

header('Content-Type: text/calendar; charset=utf-8');
header('Content-Disposition: attachment; filename="' . safe_header($event['id']) . '.ics"');
echo render_ics($event);
