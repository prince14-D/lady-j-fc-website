<?php
declare(strict_types=1);

$page = strtolower((string) ($_GET['page'] ?? 'home'));
$pageMap = [
    'home' => 'home.php',
    'about' => 'about.php',
    'teams' => 'teams.php',
    'gallery' => 'gallery.php',
    'fixtures' => 'fixtures.php',
    'news' => 'news.php',
    'register' => 'register.php',
    'sponsors' => 'sponsors.php',
    'faqs' => 'faqs.php',
    'players' => 'players.php',
    'leadership' => 'leadership.php',
    'partners' => 'partner.php',
    'contact' => 'contact.php',
    'donate' => 'donate.php',
    'player' => 'player.php',
    'parent' => 'parent/index.php',
    'coach' => 'coach/index.php',
    'admin' => 'admin.php',
    'login' => 'login.php',
];

require __DIR__ . '/' . ($pageMap[$page] ?? $pageMap['home']);
