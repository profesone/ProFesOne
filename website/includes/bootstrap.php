<?php

declare(strict_types=1);

$contactTo = 'profesone@500lines.com';
$contactFrom = 'noreply@profesone.com';

$config = __DIR__ . '/../config.php';
if (is_file($config)) {
    require $config;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function site_projects(): array
{
    return require __DIR__ . '/projects.php';
}

function site_appearances(): array
{
    $rows = require __DIR__ . '/appearances.php';
    usort($rows, static function (array $a, array $b): int {
        return strcmp($a['start'], $b['start']);
    });

    return $rows;
}

function find_appearance(string $id): ?array
{
    foreach (site_appearances() as $event) {
        if ($event['id'] === $id) {
            return $event;
        }
    }

    return null;
}

function event_bounds(array $event): array
{
    $zone = new DateTimeZone($event['timezone']);
    $start = new DateTimeImmutable($event['start'], $zone);
    $end = new DateTimeImmutable($event['end'], $zone);

    return [$start, $end];
}

function utc_stamp(DateTimeImmutable $moment): string
{
    return $moment->setTimezone(new DateTimeZone('UTC'))->format('Ymd\THis\Z');
}

function google_calendar_url(array $event): string
{
    [$start, $end] = event_bounds($event);
    $query = http_build_query([
        'action' => 'TEMPLATE',
        'text' => $event['title'],
        'dates' => utc_stamp($start) . '/' . utc_stamp($end),
        'details' => $event['details'],
        'location' => $event['location'],
    ]);

    return 'https://calendar.google.com/calendar/render?' . $query;
}

function outlook_calendar_url(array $event): string
{
    [$start, $end] = event_bounds($event);
    $query = http_build_query([
        'rru' => 'addevent',
        'subject' => $event['title'],
        'startdt' => $start->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z'),
        'enddt' => $end->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z'),
        'body' => $event['details'],
        'location' => $event['location'],
    ]);

    return 'https://outlook.office.com/calendar/0/action/compose?' . $query;
}

function apple_calendar_url(array $event): string
{
    return 'event.ics.php?id=' . rawurlencode($event['id']);
}

function ics_escape(string $value): string
{
    return str_replace(["\\", ";", ",", "\n", "\r"], ["\\\\", "\\;", "\\,", "\\n", ""], $value);
}

function render_ics(array $event): string
{
    [$start, $end] = event_bounds($event);
    $lines = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//ProFesOne//profesone.com//EN',
        'CALSCALE:GREGORIAN',
        'METHOD:PUBLISH',
        'BEGIN:VEVENT',
        'UID:' . $event['id'] . '@profesone.com',
        'DTSTAMP:' . gmdate('Ymd\THis\Z'),
        'DTSTART:' . utc_stamp($start),
        'DTEND:' . utc_stamp($end),
        'SUMMARY:' . ics_escape($event['title']),
        'LOCATION:' . ics_escape($event['location']),
        'DESCRIPTION:' . ics_escape($event['details']),
        'URL:https://www.profesone.com/appearances.php',
        'END:VEVENT',
        'END:VCALENDAR',
    ];

    return implode("\r\n", $lines) . "\r\n";
}

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
        $_SESSION['form_started'] = time();
    }

    return $_SESSION['csrf'];
}

function safe_header(string $value): string
{
    return str_replace(["\r", "\n"], '', $value);
}
