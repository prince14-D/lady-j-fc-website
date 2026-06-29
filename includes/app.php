<?php
declare(strict_types=1);

session_start();
date_default_timezone_set('Africa/Lagos');

const APP_NAME = 'Lady J Football Academy';
const PROJECT_ROOT = __DIR__ . '/..';
const STORAGE_DIR = PROJECT_ROOT . '/database';
const UPLOAD_DIR = PROJECT_ROOT . '/assets/uploads';
const DATA_FILE = STORAGE_DIR . '/academy.json';

final class StorageHelper
{
	public function __construct(private string $filePath)
	{
	}

	public function load(): array
	{
		if (!is_file($this->filePath)) {
			return [];
		}

		$raw = file_get_contents($this->filePath);
		if ($raw === false || $raw === '') {
			return [];
		}

		$decoded = json_decode($raw, true);
		return is_array($decoded) ? $decoded : [];
	}

	public function save(array $data): void
	{
		if (!is_dir(dirname($this->filePath))) {
			mkdir(dirname($this->filePath), 0775, true);
		}

		file_put_contents(
			$this->filePath,
			json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
			LOCK_EX
		);
	}
}

function helper(): StorageHelper
{
	static $helper = null;
	if (!$helper instanceof StorageHelper) {
		$helper = new StorageHelper(DATA_FILE);
	}

	return $helper;
}

function h(mixed $value): string
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function now(): string
{
	return date('Y-m-d H:i:s');
}

function uuid(string $prefix): string
{
	return $prefix . '-' . bin2hex(random_bytes(8));
}

function ensure_directory(string $path): void
{
	if (!is_dir($path)) {
		mkdir($path, 0775, true);
	}
}

function app_defaults(): array
{
	return [
		'site' => [
			'hero_title' => 'Building disciplined, fearless footballers for the next level.',
			'hero_text' => 'Lady J Football Academy develops players through elite coaching, character, fitness, and match experience.',
			'mission' => 'We help young female players grow into confident athletes with technical sharpness, tactical understanding, and leadership.',
			'contact_email' => 'hello@ladyjfootballacademy.com',
			'contact_phone' => '+234 800 000 0000',
			'address' => 'Lagos, Nigeria',
			'donate_text' => 'Support kits, transport, nutrition, pitch access, and player development programs.',
			'about_text' => 'Lady J Academy is a player-first football community built around development, discipline, and opportunity.',
		],
		'coaches' => [
			['id' => 'coach-1', 'name' => 'Coach Janet Okafor', 'role' => 'Head Coach', 'bio' => 'Lead training, tactics, and player development.', 'photo' => '', 'phone' => '+234 800 100 0001', 'email' => 'janet@ladyjfootballacademy.com'],
			['id' => 'coach-2', 'name' => 'Coach Esther Musa', 'role' => 'Assistant Coach', 'bio' => 'Works on ball mastery, fitness, and finishing.', 'photo' => '', 'phone' => '+234 800 100 0002', 'email' => 'esther@ladyjfootballacademy.com'],
			['id' => 'coach-3', 'name' => 'Coach Grace Daniel', 'role' => 'Goalkeeper Coach', 'bio' => 'Develops reaction speed, positioning, and command of the box.', 'photo' => '', 'phone' => '+234 800 100 0003', 'email' => 'grace@ladyjfootballacademy.com'],
		],
		'parents' => [
			['id' => 'parent-1', 'name' => 'Mrs. Bello', 'player_name' => 'Amina Bello', 'phone' => '+234 800 200 0001', 'email' => 'parent1@example.com', 'status' => 'active'],
			['id' => 'parent-2', 'name' => 'Mr. Chinedu', 'player_name' => 'Ruth Chinedu', 'phone' => '+234 800 200 0002', 'email' => 'parent2@example.com', 'status' => 'active'],
		],
		'fixtures' => [
			['id' => 'fix-1', 'date' => '2026-07-08', 'opponent' => 'Sunrise Academy', 'competition' => 'Friendly', 'venue' => 'Home', 'kickoff' => '15:00', 'status' => 'upcoming', 'score' => ''],
			['id' => 'fix-2', 'date' => '2026-06-15', 'opponent' => 'River Queens', 'competition' => 'League', 'venue' => 'Away', 'kickoff' => '16:00', 'status' => 'completed', 'score' => 'Lady J 3 - 1 River Queens'],
		],
		'news' => [
			['id' => 'news-1', 'title' => 'Academy pre-season camp begins', 'category' => 'Training', 'date' => '2026-06-20', 'excerpt' => 'Players reported for conditioning, technical drills, and tactical sessions ahead of the season.', 'body' => 'The camp focuses on player fitness, teamwork, and match readiness for the new season.'],
			['id' => 'news-2', 'title' => 'Top scorer award announced', 'category' => 'Awards', 'date' => '2026-06-22', 'excerpt' => 'Amina Bello leads the squad with 18 goals so far this season.', 'body' => 'The award celebrates consistent finishing and leadership in the final third.'],
		],
		'gallery' => [
			['id' => 'gal-1', 'title' => 'Training intensity', 'image' => 'assets/images/gallery-1.svg'],
			['id' => 'gal-2', 'title' => 'Match day focus', 'image' => 'assets/images/gallery-2.svg'],
			['id' => 'gal-3', 'title' => 'Celebration moments', 'image' => 'assets/images/gallery-3.svg'],
			['id' => 'gal-4', 'title' => 'Team unity', 'image' => 'assets/images/gallery-4.svg'],
		],
		'faqs' => [
			['q' => 'How do players register?', 'a' => 'Use the Player Registration page and submit the form for admin review.'],
			['q' => 'Can parents pay fees online?', 'a' => 'Fees are tracked in the portal and the admin can record payments and status updates.'],
			['q' => 'How are attendance and results managed?', 'a' => 'Coaches and admins update attendance and match results from their dashboard pages.'],
		],
		'attendance' => [
			['player_name' => 'Amina Bello', 'present' => 18, 'total' => 20],
			['player_name' => 'Ruth Chinedu', 'present' => 19, 'total' => 20],
			['player_name' => 'Esther James', 'present' => 17, 'total' => 20],
		],
		'fees' => [
			['name' => 'Amina Bello', 'due' => '0', 'status' => 'Paid'],
			['name' => 'Ruth Chinedu', 'due' => '15000', 'status' => 'Pending'],
		],
		'leadership' => [
			[
				'id' => 'lead-1',
				'name' => 'Coach Janet Okafor',
				'role' => 'Founder / Head Coach',
				'bio' => 'Focused on technical growth, discipline, and confidence.',
				'photo' => '',
			],
			[
				'id' => 'lead-2',
				'name' => 'Coach Esther Musa',
				'role' => 'Assistant Coach',
				'bio' => 'Leads conditioning, ball mastery, and match preparation.',
				'photo' => '',
			],
			[
				'id' => 'lead-3',
				'name' => 'Coach Grace Daniel',
				'role' => 'Team Manager',
				'bio' => 'Coordinates welfare, logistics, and player support.',
				'photo' => '',
			],
		],
		'partners' => [
			[
				'id' => 'partner-1',
				'name' => 'Community Sports Trust',
				'category' => 'Development Partner',
				'website' => 'https://example.com',
				'description' => 'Helping us grow access to equipment and community outreach.',
			],
			[
				'id' => 'partner-2',
				'name' => 'Pitch House Media',
				'category' => 'Media Partner',
				'website' => 'https://example.com',
				'description' => 'Capturing academy highlights and player stories.',
			],
		],
		'players' => [
			[
				'id' => 'player-1',
				'name' => 'Amina Bello',
				'username' => 'amina.bello',
				'position' => 'Forward',
				'number' => '9',
				'goals' => 18,
				'assists' => 7,
				'appearances' => 21,
				'nationality' => 'Nigeria',
				'joined' => '2024-01-10',
				'bio' => 'Clinical finisher with strong movement in the box.',
				'admin_notes' => 'Top scorer and first choice striker.',
				'photo' => '',
				'status' => 'active',
				'featured' => 1,
				'user_id' => 'user-player-1',
			],
			[
				'id' => 'player-2',
				'name' => 'Ruth Chinedu',
				'username' => 'ruth.chinedu',
				'position' => 'Midfielder',
				'number' => '8',
				'goals' => 11,
				'assists' => 12,
				'appearances' => 20,
				'nationality' => 'Nigeria',
				'joined' => '2024-02-05',
				'bio' => 'Creative central midfielder who controls tempo.',
				'admin_notes' => 'Sets pressing rhythm and transitions.',
				'photo' => '',
				'status' => 'active',
				'featured' => 1,
				'user_id' => 'user-player-2',
			],
			[
				'id' => 'player-3',
				'name' => 'Esther James',
				'username' => 'esther.james',
				'position' => 'Defender',
				'number' => '4',
				'goals' => 2,
				'assists' => 3,
				'appearances' => 19,
				'nationality' => 'Nigeria',
				'joined' => '2024-03-01',
				'bio' => 'Reliable defender who reads danger early.',
				'admin_notes' => 'Leadership quality in the back line.',
				'photo' => '',
				'status' => 'active',
				'featured' => 0,
				'user_id' => 'user-player-3',
			],
		],
		'users' => [
			[
				'id' => 'user-admin-1',
				'role' => 'admin',
				'name' => 'Academy Admin',
				'username' => 'admin@ladyjfc.com',
				'password_hash' => password_hash('Admin@12345', PASSWORD_DEFAULT),
				'player_id' => null,
			],
			[
				'id' => 'user-player-1',
				'role' => 'player',
				'name' => 'Amina Bello',
				'username' => 'amina.bello',
				'password_hash' => password_hash('Player@12345', PASSWORD_DEFAULT),
				'player_id' => 'player-1',
			],
			[
				'id' => 'user-player-2',
				'role' => 'player',
				'name' => 'Ruth Chinedu',
				'username' => 'ruth.chinedu',
				'password_hash' => password_hash('Player@12345', PASSWORD_DEFAULT),
				'player_id' => 'player-2',
			],
			[
				'id' => 'user-player-3',
				'role' => 'player',
				'name' => 'Esther James',
				'username' => 'esther.james',
				'password_hash' => password_hash('Player@12345', PASSWORD_DEFAULT),
				'player_id' => 'player-3',
			],
			[
				'id' => 'user-coach-1',
				'role' => 'coach',
				'name' => 'Coach Janet Okafor',
				'username' => 'coach.janet',
				'password_hash' => password_hash('Coach@12345', PASSWORD_DEFAULT),
				'player_id' => null,
			],
			[
				'id' => 'user-parent-1',
				'role' => 'parent',
				'name' => 'Mrs. Bello',
				'username' => 'parent.bello',
				'password_hash' => password_hash('Parent@12345', PASSWORD_DEFAULT),
				'player_id' => null,
			],
			[
				'id' => 'user-parent-2',
				'role' => 'parent',
				'name' => 'Mr. Chinedu',
				'username' => 'parent.chinedu',
				'password_hash' => password_hash('Parent@12345', PASSWORD_DEFAULT),
				'player_id' => null,
			],
		],
		'messages' => [],
		'donations' => [],
		'registrations' => [],
	];
}

function load_app_data(): array
{
	$data = helper()->load();
	if (!$data) {
		$data = app_defaults();
		helper()->save($data);
		return $data;
	}

	$defaults = app_defaults();
	foreach ($defaults as $key => $value) {
		if (!array_key_exists($key, $data)) {
			$data[$key] = $value;
		}
	}

	return $data;
}

function save_app_data(array $data): void
{
	helper()->save($data);
}

function find_by_id(array $items, string $id): ?array
{
	foreach ($items as $item) {
		if (($item['id'] ?? null) === $id) {
			return $item;
		}
	}

	return null;
}

function find_index_by_id(array $items, string $id): ?int
{
	foreach ($items as $index => $item) {
		if (($item['id'] ?? null) === $id) {
			return $index;
		}
	}

	return null;
}

function current_user(array $data): ?array
{
	if (empty($_SESSION['user_id'])) {
		return null;
	}

	return find_by_id($data['users'], (string) $_SESSION['user_id']);
}

function redirect_to(string $page, array $params = []): never
{
	$pageFileMap = [
		'home' => 'index.php',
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
		'login' => 'login.php',
		'player' => 'player.php',
		'parent' => 'parent/index.php',
		'coach' => 'coach/index.php',
		'admin' => 'admin.php',
	];
	$path = $pageFileMap[$page] ?? 'index.php';
	$query = http_build_query($params);
	header('Location: ' . $path . ($query !== '' ? '?' . $query : ''));
	exit;
}

function require_role(?array $user, string $role): void
{
	if (!$user || ($user['role'] ?? null) !== $role) {
		redirect_to('login', ['role' => $role]);
	}
}

function avatar_svg(string $name, string $accent = '#0f766e'): string
{
	$parts = preg_split('/\s+/', trim($name)) ?: [];
	$initials = '';
	foreach ($parts as $part) {
		$initials .= strtoupper(substr($part, 0, 1));
	}
	$initials = substr($initials ?: 'LJ', 0, 2);

	$svg = sprintf(
		'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0%%" stop-color="#0f172a"/><stop offset="100%%" stop-color="%s"/></linearGradient></defs><rect width="400" height="400" rx="40" fill="url(#g)"/><circle cx="300" cy="110" r="90" fill="rgba(255,255,255,0.08)"/><circle cx="100" cy="320" r="110" fill="rgba(255,255,255,0.08)"/><text x="50%%" y="52%%" dominant-baseline="middle" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-size="130" font-weight="700">%s</text></svg>',
		h($accent),
		h($initials)
	);

	return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
}

function photo_src(?string $path, string $name): string
{
	if ($path && is_file(PROJECT_ROOT . '/' . $path)) {
		return $path;
	}

	return avatar_svg($name);
}

function upload_image(string $field, ?string $existing = null): ?string
{
	if (empty($_FILES[$field]) || !is_array($_FILES[$field])) {
		return $existing;
	}

	if (($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
		return $existing;
	}

	if (($_FILES[$field]['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
		return $existing;
	}

	$tmp = (string) ($_FILES[$field]['tmp_name'] ?? '');
	if (!is_uploaded_file($tmp)) {
		return $existing;
	}

	$maxSize = 5 * 1024 * 1024;
	if (($_FILES[$field]['size'] ?? 0) > $maxSize) {
		return $existing;
	}

	$info = new finfo(FILEINFO_MIME_TYPE);
	$mime = $info->file($tmp) ?: '';
	$extensions = [
		'image/jpeg' => 'jpg',
		'image/png' => 'png',
		'image/gif' => 'gif',
		'image/webp' => 'webp',
	];

	if (!isset($extensions[$mime])) {
		return $existing;
	}

	ensure_directory(UPLOAD_DIR);
	$filename = uuid('photo') . '.' . $extensions[$mime];
	$destination = UPLOAD_DIR . '/' . $filename;
	if (!move_uploaded_file($tmp, $destination)) {
		return $existing;
	}

	return 'uploads/' . $filename;
}

function normalize_int(mixed $value, int $default = 0): int
{
	if ($value === null || $value === '') {
		return $default;
	}

	return (int) $value;
}

function top_scorer(array $players): ?array
{
	if (!$players) {
		return null;
	}

	usort($players, static function (array $left, array $right): int {
		return ($right['goals'] ?? 0) <=> ($left['goals'] ?? 0) ?: strcmp((string) ($left['name'] ?? ''), (string) ($right['name'] ?? ''));
	});

	return $players[0] ?? null;
}

function sorted_players(array $players): array
{
	usort($players, static function (array $left, array $right): int {
		return ($right['goals'] ?? 0) <=> ($left['goals'] ?? 0) ?: strcmp((string) ($left['name'] ?? ''), (string) ($right['name'] ?? ''));
	});

	return $players;
}

function total_goals(array $players): int
{
	$sum = 0;
	foreach ($players as $player) {
		$sum += (int) ($player['goals'] ?? 0);
	}

	return $sum;
}

function consume_flash(): ?string
{
	if (!isset($_SESSION['flash_message'])) {
		return null;
	}

	$message = (string) $_SESSION['flash_message'];
	unset($_SESSION['flash_message']);
	return $message;
}

function set_flash(string $message): void
{
	$_SESSION['flash_message'] = $message;
}

function nav_item(string $page, string $label, string $activePage): string
{
	$active = $page === $activePage ? 'active' : '';
	$pageFileMap = [
		'home' => 'index.php',
		'about' => 'about.php',
		'players' => 'players.php',
		'leadership' => 'leadership.php',
		'partners' => 'partner.php',
		'contact' => 'contact.php',
		'donate' => 'donate.php',
		'login' => 'login.php',
		'player' => 'player.php',
		'admin' => 'admin.php',
	];
	$href = $pageFileMap[$page] ?? 'index.php';
	return '<a class="nav-link ' . h($active) . '" href="' . h($href) . '">' . h($label) . '</a>';
}

function layout(string $title, string $activePage, string $content, ?array $user, ?string $flash = null): void
{
	$roleLabel = $user ? ucfirst((string) ($user['role'] ?? 'user')) . ' area' : 'Guest';
	$siteAddress = $GLOBALS['site_address'] ?? 'Lagos, Nigeria';
	$siteEmail = $GLOBALS['site_email'] ?? 'hello@ladyjfootballacademy.com';
	?>
	<!doctype html>
	<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?= h($title) ?> - <?= h(APP_NAME) ?></title>
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
		<link rel="stylesheet" href="assets/css/style.css">
		<style>
			:root {
				--bg: #07111d;
				--panel: rgba(10, 18, 30, 0.88);
				--border: rgba(255, 255, 255, 0.08);
				--text: #f4f7fb;
				--muted: #9fb2c7;
				--accent: #f6c453;
				--accent-2: #2dd4bf;
				--danger: #fb7185;
				--shadow: 0 24px 80px rgba(0, 0, 0, 0.35);
				--radius: 24px;
			}
			* { box-sizing: border-box; }
			html, body { margin: 0; min-height: 100%; }
			body {
				font-family: Georgia, 'Times New Roman', serif;
				background:
					radial-gradient(circle at top left, rgba(45, 212, 191, 0.16), transparent 24%),
					radial-gradient(circle at 85% 15%, rgba(246, 196, 83, 0.18), transparent 26%),
					linear-gradient(180deg, #050b13 0%, #08121e 45%, #0f1726 100%);
				color: var(--text);
				line-height: 1.6;
			}
			a { color: inherit; text-decoration: none; }
			img { max-width: 100%; display: block; }
			.shell { width: min(1180px, calc(100% - 32px)); margin: 0 auto; }
			.topbar { position: sticky; top: 0; z-index: 30; backdrop-filter: blur(18px); background: rgba(5, 11, 19, 0.72); border-bottom: 1px solid var(--border); }
			.topbar-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 18px 0; }
			.brand { display: flex; align-items: center; gap: 14px; font-weight: 700; letter-spacing: 0.04em; }
			.brand-mark { width: 48px; height: 48px; border-radius: 16px; background: linear-gradient(145deg, var(--accent), #fff0b8); color: #08111d; display: grid; place-items: center; font-size: 1.1rem; font-weight: 900; box-shadow: 0 12px 40px rgba(246, 196, 83, 0.22); }
			.brand small { display: block; color: var(--muted); font-weight: 400; letter-spacing: 0; }
			.nav { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: flex-end; }
			.nav-link { padding: 10px 14px; border: 1px solid transparent; border-radius: 999px; color: var(--muted); transition: 0.2s ease; }
			.nav-link:hover, .nav-link.active { background: rgba(255, 255, 255, 0.06); color: var(--text); border-color: var(--border); }
			.hero { padding: 42px 0 28px; }
			.hero-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 24px; align-items: stretch; }
			.panel { background: linear-gradient(180deg, rgba(11, 18, 29, 0.96), rgba(8, 15, 25, 0.94)); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow); }
			.hero-copy { padding: 34px; position: relative; overflow: hidden; }
			.hero-copy::after { content: ''; position: absolute; inset: auto -60px -80px auto; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(circle, rgba(45, 212, 191, 0.26), transparent 70%); }
			.eyebrow { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px; border: 1px solid rgba(246, 196, 83, 0.25); color: #ffe8a6; background: rgba(246, 196, 83, 0.08); letter-spacing: 0.08em; text-transform: uppercase; font-size: 0.75rem; }
			h1, h2, h3, h4 { font-family: 'Trebuchet MS', 'Segoe UI', sans-serif; margin: 0; line-height: 1.1; }
			h1 { font-size: clamp(2.4rem, 6vw, 4.9rem); margin-top: 18px; max-width: 12ch; }
			h2 { font-size: clamp(1.6rem, 3vw, 2.6rem); }
			h3 { font-size: 1.25rem; }
			p { margin: 0; color: var(--muted); }
			.hero-copy p { max-width: 64ch; margin-top: 16px; font-size: 1.02rem; }
			.hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
			.btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; border-radius: 999px; border: 1px solid transparent; font-weight: 700; transition: 0.2s ease; cursor: pointer; }
			.btn-primary { background: linear-gradient(135deg, var(--accent), #ffe38f); color: #0d1623; }
			.btn-primary:hover { transform: translateY(-1px); }
			.btn-secondary { border-color: var(--border); background: rgba(255,255,255,0.03); color: var(--text); }
			.btn-secondary:hover { background: rgba(255,255,255,0.08); }
			.stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-top: 24px; }
			.stat { padding: 18px; border-radius: 20px; background: rgba(255,255,255,0.04); border: 1px solid var(--border); }
			.stat strong { display: block; font-size: 1.55rem; color: #fff; }
			.hero-aside { padding: 20px; display: grid; gap: 16px; }
			.score-card, .card, .section-card { background: rgba(255,255,255,0.04); border: 1px solid var(--border); border-radius: 24px; }
			.score-card { background: linear-gradient(160deg, rgba(246, 196, 83, 0.18), rgba(45, 212, 191, 0.12)); border-color: rgba(246, 196, 83, 0.18); padding: 20px; }
			.score-row { display: flex; gap: 16px; align-items: center; }
			.avatar { width: 88px; height: 88px; border-radius: 24px; object-fit: cover; flex-shrink: 0; border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.04); }
			.score-meta { display: flex; flex-direction: column; gap: 4px; }
			.badge { display: inline-flex; align-items: center; justify-content: center; padding: 6px 10px; border-radius: 999px; font-size: 0.78rem; font-weight: 700; background: rgba(45, 212, 191, 0.12); color: #9af3e9; border: 1px solid rgba(45, 212, 191, 0.22); width: fit-content; }
			.content { padding: 8px 0 56px; }
			.section { margin-top: 28px; }
			.section-head { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
			.section-head p { max-width: 68ch; }
			.grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
			.grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
			.grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
			.card { padding: 22px; }
			.card strong, .card h3 { color: #fff; }
			.card p { margin-top: 10px; }
			.player-tile { overflow: hidden; position: relative; }
			.player-photo { aspect-ratio: 1 / 1; object-fit: cover; border-radius: 20px; width: 100%; border: 1px solid var(--border); background: rgba(255,255,255,0.04); }
			.player-tile .tile-body { padding-top: 16px; }
			.tile-stats { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
			.pill { padding: 7px 10px; border-radius: 999px; background: rgba(255,255,255,0.06); border: 1px solid var(--border); color: #d3deea; font-size: 0.85rem; }
			.page-hero { padding: 34px; }
			.page-hero p { margin-top: 12px; max-width: 70ch; }
			.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
			.field { display: flex; flex-direction: column; gap: 8px; }
			label { font-size: 0.9rem; color: #dce7f4; }
			input, select, textarea { width: 100%; border-radius: 16px; border: 1px solid rgba(255,255,255,0.12); background: rgba(6, 11, 18, 0.7); color: var(--text); padding: 13px 14px; outline: none; font: inherit; }
			textarea { min-height: 120px; resize: vertical; }
			input:focus, select:focus, textarea:focus { border-color: rgba(45, 212, 191, 0.5); box-shadow: 0 0 0 3px rgba(45, 212, 191, 0.12); }
			.form-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 6px; }
			.table-wrap { overflow-x: auto; }
			table { width: 100%; border-collapse: collapse; }
			th, td { padding: 12px 10px; border-bottom: 1px solid var(--border); text-align: left; }
			th { color: #dce7f4; font-size: 0.92rem; }
			td { color: var(--muted); vertical-align: top; }
			.notice { padding: 14px 16px; border-radius: 18px; background: rgba(45, 212, 191, 0.12); border: 1px solid rgba(45, 212, 191, 0.2); color: #c2fff6; }
			.danger { background: rgba(251, 113, 133, 0.12); border-color: rgba(251, 113, 133, 0.2); color: #ffd1d9; }
			.footer { margin: 36px 0 34px; padding: 22px 0 0; border-top: 1px solid var(--border); color: var(--muted); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 16px; }
			.split { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 18px; }
			.mini-list { display: grid; gap: 12px; }
			.mini-row { display: flex; gap: 12px; align-items: center; justify-content: space-between; padding: 14px 16px; border-radius: 18px; background: rgba(255,255,255,0.04); border: 1px solid var(--border); }
			.mini-row span { color: #dce7f4; }
			.login-wrap { width: min(560px, 100%); margin: 34px auto 64px; }
			.muted { color: var(--muted); }
			.spacer { height: 10px; }
			@media (max-width: 980px) { .hero-grid, .grid-2, .grid-3, .grid-4, .split { grid-template-columns: 1fr; } .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .topbar-inner { flex-direction: column; align-items: flex-start; } .nav { justify-content: flex-start; } }
			@media (max-width: 640px) { .shell { width: min(100% - 20px, 1180px); } .hero-copy, .page-hero, .card, .score-card { padding: 18px; } .stats-grid { grid-template-columns: 1fr; } .form-grid { grid-template-columns: 1fr; } h1 { max-width: none; } }
		</style>
	</head>
	<body>
		<header class="topbar">
			<div class="shell topbar-inner">
				<a class="brand" href="?page=home">
					<div class="brand-mark">LJ</div>
					<div><?= h(APP_NAME) ?><small>Elite women's football development</small></div>
				</a>
				<nav class="nav" aria-label="Main navigation">
					<?= nav_item('home', 'Home', $activePage) ?>
					<?= nav_item('about', 'About', $activePage) ?>
					<?= nav_item('teams', 'Teams', $activePage) ?>
					<?= nav_item('gallery', 'Gallery', $activePage) ?>
					<?= nav_item('fixtures', 'Fixtures', $activePage) ?>
					<?= nav_item('news', 'News', $activePage) ?>
					<?= nav_item('register', 'Register', $activePage) ?>
					<?= nav_item('players', 'Players', $activePage) ?>
					<?= nav_item('sponsors', 'Sponsors', $activePage) ?>
					<?= nav_item('faqs', 'FAQs', $activePage) ?>
					<?= nav_item('contact', 'Contact', $activePage) ?>
					<?php if ($user && ($user['role'] ?? '') === 'player'): ?><?= nav_item('player', 'Player Portal', $activePage) ?><?php endif; ?>
					<?php if ($user && ($user['role'] ?? '') === 'parent'): ?><?= nav_item('parent', 'Parent Portal', $activePage) ?><?php endif; ?>
					<?php if ($user && ($user['role'] ?? '') === 'coach'): ?><?= nav_item('coach', 'Coach Portal', $activePage) ?><?php endif; ?>
					<?php if ($user && ($user['role'] ?? '') === 'admin'): ?><?= nav_item('admin', 'Admin', $activePage) ?><?php endif; ?>
					<?php if ($user): ?>
						<form method="post" style="display:inline; margin:0;">
							<input type="hidden" name="action" value="logout">
							<button class="btn btn-secondary" type="submit">Logout</button>
						</form>
					<?php else: ?><?= nav_item('login', 'Login', $activePage) ?><?php endif; ?>
				</nav>
			</div>
		</header>
		<main class="shell content">
			<?php if ($flash): ?><div class="notice"><?= h($flash) ?></div><div class="spacer"></div><?php endif; ?>
			<?= $content ?>
		</main>
		<footer class="shell footer">
			<div><strong><?= h(APP_NAME) ?></strong><br><span><?= h('Member area: ' . $roleLabel) ?></span></div>
			<div><span><?= h($siteAddress) ?></span><br><span><?= h($siteEmail) ?></span></div>
		</footer>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
		<script src="assets/js/app.js"></script>
		<script>
		(() => {
			const slider = document.querySelector('[data-slider]');
			if (!slider) return;

			const track = slider.querySelector('[data-slider-track]');
			const slides = Array.from(slider.querySelectorAll('[data-slider-slide]'));
			const prev = slider.querySelector('[data-slider-prev]');
			const next = slider.querySelector('[data-slider-next]');
			const dots = Array.from(slider.querySelectorAll('[data-slider-dot]'));
			if (!track || !slides.length) return;

			let index = 0;
			let timer = null;

			const render = (nextIndex) => {
				index = (nextIndex + slides.length) % slides.length;
				track.style.transform = `translateX(-${index * 100}%)`;
				dots.forEach((dot, dotIndex) => dot.classList.toggle('is-active', dotIndex === index));
			};

			const restart = () => {
				if (timer) clearInterval(timer);
				timer = setInterval(() => render(index + 1), 6000);
			};

			prev?.addEventListener('click', () => { render(index - 1); restart(); });
			next?.addEventListener('click', () => { render(index + 1); restart(); });
			dots.forEach((dot, dotIndex) => dot.addEventListener('click', () => { render(dotIndex); restart(); }));

			render(0);
			restart();
		})();
		</script>
	</body>
	</html>
	<?php
}

function player_card(array $player): string
{
	$name = (string) ($player['name'] ?? 'Player');
	$photo = photo_src($player['photo'] ?? '', $name);
	ob_start(); ?>
	<article class="card player-tile">
		<img class="player-photo" src="<?= h($photo) ?>" alt="<?= h($name) ?>">
		<div class="tile-body">
			<div class="badge"><?= h(!empty($player['featured']) ? 'Featured' : 'Squad') ?></div>
			<h3 style="margin-top: 12px;"><?= h($name) ?></h3>
			<p><?= h($player['position'] ?? 'Player') ?> • Shirt <?= h($player['number'] ?? '-') ?> • <?= h(ucfirst((string) ($player['status'] ?? 'active'))) ?></p>
			<div class="tile-stats"><span class="pill"><?= h((string) ($player['goals'] ?? 0)) ?> goals</span><span class="pill"><?= h((string) ($player['assists'] ?? 0)) ?> assists</span><span class="pill"><?= h((string) ($player['appearances'] ?? 0)) ?> apps</span></div>
		</div>
	</article>
	<?php return (string) ob_get_clean();
}

function leadership_card(array $item): string
{
	$photo = photo_src($item['photo'] ?? '', (string) ($item['name'] ?? 'Leader'));
	ob_start(); ?>
	<article class="card">
		<div class="score-row">
			<img class="avatar" src="<?= h($photo) ?>" alt="<?= h($item['name'] ?? 'Leader') ?>">
			<div class="score-meta"><div class="badge"><?= h($item['role'] ?? 'Leadership') ?></div><h3><?= h($item['name'] ?? '') ?></h3><p><?= h($item['bio'] ?? '') ?></p></div>
		</div>
	</article>
	<?php return (string) ob_get_clean();
}

function partner_card(array $item): string
{
	ob_start(); ?>
	<article class="card">
		<div class="badge"><?= h($item['category'] ?? 'Partner') ?></div>
		<h3 style="margin-top: 12px;"><?= h($item['name'] ?? '') ?></h3>
		<p><?= h($item['description'] ?? '') ?></p>
		<?php if (!empty($item['website'])): ?><p style="margin-top: 14px;"><a class="btn btn-secondary" href="<?= h($item['website']) ?>" target="_blank" rel="noopener">Visit partner</a></p><?php endif; ?>
	</article>
	<?php return (string) ob_get_clean();
}

function render_banner(string $eyebrow, string $title, string $text): string
{
	ob_start(); ?>
	<section class="panel page-hero">
		<div class="eyebrow"><?= h($eyebrow) ?></div>
		<h1 style="margin-top: 16px; max-width: none;"><?= h($title) ?></h1>
		<p><?= h($text) ?></p>
	</section>
	<?php return (string) ob_get_clean();
}

function render_teams(array $data): string
{
	ob_start();
	echo render_banner('Teams', 'Meet the coaches and squads driving Lady J Academy', 'This page brings together the technical staff and the main squad groups in one place.');
	?>
	<section class="section">
		<div class="section-head"><div><div class="eyebrow">Our Coaches</div><h2 style="margin-top: 12px;">Technical staff</h2></div></div>
		<div class="grid-3"><?php foreach ($data['coaches'] as $coach): ?>
			<article class="card">
				<div class="score-row"><img class="avatar" src="<?= h(photo_src($coach['photo'] ?? '', (string) ($coach['name'] ?? 'Coach'))) ?>" alt="<?= h($coach['name'] ?? '') ?>"><div class="score-meta"><div class="badge"><?= h($coach['role'] ?? 'Coach') ?></div><h3><?= h($coach['name'] ?? '') ?></h3><p><?= h($coach['bio'] ?? '') ?></p></div></div>
				<div class="spacer"></div>
				<p class="muted"><?= h($coach['email'] ?? '') ?></p>
				<p class="muted"><?= h($coach['phone'] ?? '') ?></p>
			</article>
		<?php endforeach; ?></div>
	</section>
	<section class="section">
		<div class="section-head"><div><div class="eyebrow">Players</div><h2 style="margin-top: 12px;">Current squad</h2></div></div>
		<div class="grid-3"><?php foreach (array_slice(sorted_players($data['players']), 0, 6) as $player): ?><?= player_card($player) ?><?php endforeach; ?></div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_gallery(array $data): string
{
	ob_start();
	echo render_banner('Gallery', 'Training, matches, and academy moments', 'A visual snapshot of the work, energy, and progress inside the academy.');
	?>
	<section class="section grid-2"><?php foreach ($data['gallery'] as $item): ?>
		<article class="card">
			<img class="player-photo" src="<?= h($item['image'] ?? '') ?>" alt="<?= h($item['title'] ?? 'Gallery image') ?>">
			<h3 style="margin-top: 14px;"><?= h($item['title'] ?? '') ?></h3>
		</article>
	<?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_fixtures(array $data): string
{
	$fixtures = $data['fixtures'] ?? [];
	ob_start();
	echo render_banner('Fixtures & Results', 'Upcoming matches and recent results', 'Track the next game and review the latest scorelines.');
	?>
	<section class="section grid-2">
		<div class="card">
			<div class="badge">Upcoming</div>
			<div class="table-wrap" style="margin-top: 14px;">
				<table>
					<tr><th>Date</th><th>Opponent</th><th>Venue</th><th>Status</th></tr>
					<?php foreach ($fixtures as $fixture): ?>
						<tr>
							<td><?= h($fixture['date'] ?? '') ?></td>
							<td><?= h($fixture['opponent'] ?? '') ?></td>
							<td><?= h($fixture['venue'] ?? '') ?></td>
							<td><?= h($fixture['status'] ?? '') ?></td>
						</tr>
					<?php endforeach; ?>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="badge">Results</div>
			<div class="mini-list" style="margin-top: 14px;">
				<?php foreach ($fixtures as $fixture): ?>
					<div class="mini-row"><span><?= h($fixture['opponent'] ?? '') ?></span><strong><?= h((($fixture['score'] ?? '') !== '' ? (string) $fixture['score'] : 'Pending')) ?></strong></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_news(array $data): string
{
	ob_start();
	echo render_banner('News & Blog', 'Latest academy updates', 'Read training notes, match updates, and academy announcements.');
	?>
	<section class="section grid-2"><?php foreach ($data['news'] as $post): ?>
		<article class="card">
			<div class="badge"><?= h($post['category'] ?? 'News') ?></div>
			<h3 style="margin-top: 12px;"><?= h($post['title'] ?? '') ?></h3>
			<p class="muted" style="margin-top: 8px;"><?= h($post['date'] ?? '') ?></p>
			<p><?= h($post['excerpt'] ?? '') ?></p>
		</article>
	<?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_register(array $data): string
{
	ob_start();
	echo render_banner('Player Registration', 'Register a new player for Lady J Academy', 'Submit the form below so the admin can review the player profile.');
	?>
	<section class="section grid-2">
		<div class="card">
			<div class="badge">Registration form</div>
			<form method="post" class="mini-list" style="margin-top: 14px;">
				<input type="hidden" name="action" value="register_player">
				<div class="field"><label>Full name</label><input name="name" required></div>
				<div class="field"><label>Email</label><input name="email" type="email" required></div>
				<div class="field"><label>Phone</label><input name="phone" required></div>
				<div class="field"><label>Position</label><input name="position" required></div>
				<div class="field"><label>Age group</label><input name="age_group" placeholder="U15 / U17 / Senior" required></div>
				<div class="field"><label>Message</label><textarea name="message" placeholder="Tell us about the player"></textarea></div>
				<div class="form-actions"><button class="btn btn-primary" type="submit">Submit registration</button></div>
			</form>
		</div>
		<div class="card">
			<div class="badge">What happens next</div>
			<p style="margin-top: 12px;">The academy reviews the registration, contacts the family, and adds the player to the database-backed squad list after approval.</p>
			<div class="spacer"></div>
			<div class="badge">Recent registrations</div>
			<div class="mini-list" style="margin-top: 14px;">
				<?php foreach (array_reverse($data['registrations']) as $item): ?>
					<div class="mini-row" style="align-items:flex-start; flex-direction:column;"><span><strong><?= h($item['name'] ?? '') ?></strong> • <?= h($item['position'] ?? '') ?></span><span class="muted"><?= h($item['message'] ?? '') ?></span></div>
				<?php endforeach; ?>
				<?php if (!$data['registrations']): ?><p class="muted">No registrations yet.</p><?php endif; ?>
			</div>
		</div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_sponsors(array $data): string
{
	ob_start();
	echo render_banner('Sponsors', 'Organizations and supporters powering the academy', 'Partnerships help with equipment, travel, media coverage, and player welfare.');
	?>
	<section class="section grid-3"><?php foreach ($data['partners'] as $partner): ?><?= partner_card($partner) ?><?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_faqs(array $data): string
{
	ob_start();
	echo render_banner('FAQs', 'Common questions about the academy', 'Short answers for players, parents, coaches, and visitors.');
	?>
	<section class="section grid-2"><?php foreach ($data['faqs'] as $faq): ?>
		<article class="card">
			<div class="badge">Question</div>
			<h3 style="margin-top: 12px;"><?= h($faq['q'] ?? '') ?></h3>
			<p><?= h($faq['a'] ?? '') ?></p>
		</article>
	<?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_parent_portal(array $data, array $user): string
{
	$attendance = $data['attendance'] ?? [];
	$fees = $data['fees'] ?? [];
	ob_start();
	echo render_banner('Parent Portal', 'Monitor attendance, fees, and performance', 'Parents can review key player updates and academy notices here.');
	?>
	<section class="section grid-3">
		<div class="card"><div class="badge">Attendance</div><strong style="display:block; margin-top: 12px; font-size: 2rem;"><?= h((string) count($attendance)) ?></strong><p>Tracked players</p></div>
		<div class="card"><div class="badge">Fees</div><strong style="display:block; margin-top: 12px; font-size: 2rem;"><?= h((string) count($fees)) ?></strong><p>Fee records</p></div>
		<div class="card"><div class="badge">Announcements</div><strong style="display:block; margin-top: 12px; font-size: 2rem;"><?= h((string) count($data['news'])) ?></strong><p>Latest updates</p></div>
	</section>
	<section class="section grid-2">
		<div class="card"><div class="badge">Attendance summary</div><div class="mini-list" style="margin-top: 14px;"><?php foreach ($attendance as $row): ?><div class="mini-row"><span><?= h($row['player_name'] ?? '') ?></span><strong><?= h((string) ($row['present'] ?? 0)) ?>/<?= h((string) ($row['total'] ?? 0)) ?></strong></div><?php endforeach; ?></div></div>
		<div class="card"><div class="badge">Fee summary</div><div class="mini-list" style="margin-top: 14px;"><?php foreach ($fees as $row): ?><div class="mini-row"><span><?= h($row['name'] ?? '') ?></span><strong><?= h($row['status'] ?? '') ?></strong></div><?php endforeach; ?></div></div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_coach_portal(array $data, array $user): string
{
	ob_start();
	echo render_banner('Coach Portal', 'Manage players, attendance, plans, and reports', 'This page gives coaches a simple operating view for the academy.');
	?>
	<section class="section grid-3">
		<div class="card"><div class="badge">Players</div><strong style="display:block; margin-top: 12px; font-size: 2rem;"><?= h((string) count($data['players'])) ?></strong><p>Squad members</p></div>
		<div class="card"><div class="badge">Fixtures</div><strong style="display:block; margin-top: 12px; font-size: 2rem;"><?= h((string) count($data['fixtures'])) ?></strong><p>Scheduled matches</p></div>
		<div class="card"><div class="badge">News</div><strong style="display:block; margin-top: 12px; font-size: 2rem;"><?= h((string) count($data['news'])) ?></strong><p>Updates posted</p></div>
	</section>
	<section class="section grid-2">
		<div class="card"><div class="badge">Training plan</div><p style="margin-top: 12px;">Create weekly drills, fitness work, and tactical assignments from this portal.</p><div class="spacer"></div><div class="notice">Training plan management can be connected to StorageHelper records next.</div></div>
		<div class="card"><div class="badge">Match results</div><div class="mini-list" style="margin-top: 14px;"><?php foreach ($data['fixtures'] as $fixture): ?><div class="mini-row"><span><?= h($fixture['opponent'] ?? '') ?></span><strong><?= h($fixture['score'] ?: 'Pending') ?></strong></div><?php endforeach; ?></div></div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_home(array $data): string
{
	$players = sorted_players($data['players']);
	$top = top_scorer($players);
	$featured = array_slice(array_values(array_filter($players, static fn (array $player): bool => !empty($player['featured']))), 0, 4);
	$leadership = array_slice($data['leadership'], 0, 3);
	$site = $data['site'];
	$slides = [
		[
			'eyebrow' => 'Elite training',
			'title' => 'Train with discipline, speed, and confidence.',
			'text' => 'Focused coaching sessions build stronger technique, stronger decisions, and a stronger football identity for every player.',
			'image' => 'assets/images/slider-1.svg',
			'button_1_label' => 'View players',
			'button_1_href' => '?page=players',
			'button_2_label' => 'Contact academy',
			'button_2_href' => '?page=contact',
		],
		[
			'eyebrow' => 'Player development',
			'title' => 'Track goals, assists, and every detail.',
			'text' => 'The admin portal lets coaches update performance metrics, photos, notes, and player records without a database.',
			'image' => 'assets/images/slider-2.svg',
			'button_1_label' => 'Player login',
			'button_1_href' => '?page=login&role=player',
			'button_2_label' => 'Meet the team',
			'button_2_href' => '?page=leadership',
		],
		[
			'eyebrow' => 'Community support',
			'title' => 'Partners and donors help the academy grow.',
			'text' => 'Support pitch access, travel, training gear, nutrition, and development programs that move the girls forward.',
			'image' => 'assets/images/slider-3.svg',
			'button_1_label' => 'Donate',
			'button_1_href' => '?page=donate',
			'button_2_label' => 'Our partners',
			'button_2_href' => '?page=partners',
		],
	];
	ob_start(); ?>
	<section class="hero"><div class="hero-grid"><div class="panel hero-copy"><div class="eyebrow">Football academy • player development • leadership</div><h1><?= h($site['hero_title'] ?? 'Lady J Football Academy') ?></h1><p><?= h($site['hero_text'] ?? '') ?></p><div class="hero-actions"><a class="btn btn-primary" href="?page=players">View players</a><a class="btn btn-secondary" href="?page=donate">Support the academy</a></div><div class="stats-grid"><div class="stat"><strong><?= h((string) count($players)) ?></strong><span>Registered players</span></div><div class="stat"><strong><?= h((string) total_goals($players)) ?></strong><span>Total goals</span></div><div class="stat"><strong><?= h((string) count($leadership)) ?></strong><span>Team leaders</span></div><div class="stat"><strong><?= h((string) count($data['partners'])) ?></strong><span>Partners</span></div></div></div><aside class="panel hero-aside"><div class="score-card"><div class="badge">Highest goal scorer</div><?php if ($top): ?><div class="score-row" style="margin-top: 14px;"><img class="avatar" src="<?= h(photo_src($top['photo'] ?? '', (string) $top['name'])) ?>" alt="<?= h($top['name'] ?? '') ?>"><div class="score-meta"><h3><?= h($top['name'] ?? '') ?></h3><p><?= h($top['position'] ?? '') ?> • Shirt <?= h($top['number'] ?? '') ?></p><strong style="font-size: 2rem; color: #fff;"><?= h((string) ($top['goals'] ?? 0)) ?> goals</strong><p><?= h($top['bio'] ?? '') ?></p></div></div><?php else: ?><p style="margin-top: 12px;">No players have been added yet.</p><?php endif; ?></div><div class="card"><div class="badge">Academy focus</div><h3 style="margin-top: 12px;">Technical growth with character</h3><p><?= h($site['mission'] ?? '') ?></p></div></aside></div></section>
	<?= render_slider($slides) ?>
	<section class="section"><div class="section-head"><div><div class="eyebrow">Featured squad</div><h2 style="margin-top: 12px;">Players leading the charge</h2></div><a class="btn btn-secondary" href="?page=player">Player login area</a></div><div class="grid-4"><?php foreach ($featured as $player): ?><?= player_card($player) ?><?php endforeach; ?></div></section>
	<section class="section split"><div class="card"><div class="badge">About the academy</div><h3 style="margin-top: 12px;">A growth path for serious footballers</h3><p style="margin-top: 10px;"><?= h($site['mission'] ?? '') ?></p><p style="margin-top: 10px;">We combine conditioning, tactical intelligence, match review, and mentoring to help each player move forward with purpose.</p></div><div class="card"><div class="badge">Support the team</div><h3 style="margin-top: 12px;">Funding helps with real needs</h3><p style="margin-top: 10px;"><?= h($site['donate_text'] ?? '') ?></p><div class="hero-actions"><a class="btn btn-primary" href="?page=donate">Donate now</a><a class="btn btn-secondary" href="?page=contact">Contact us</a></div></div></section>
	<section class="section"><div class="section-head"><div><div class="eyebrow">Team leadership</div><h2 style="margin-top: 12px;">The people guiding the academy</h2></div></div><div class="grid-3"><?php foreach ($leadership as $leader): ?><?= leadership_card($leader) ?><?php endforeach; ?></div></section>
	<?php return (string) ob_get_clean();
}

function render_slider(array $slides): string
{
	ob_start(); ?>
	<section class="section slider-section">
		<div class="academy-slider" data-slider>
			<div class="slider-track" data-slider-track>
				<?php foreach ($slides as $slide): ?>
					<article class="slider-slide" data-slider-slide>
						<div class="slider-copy">
							<div class="eyebrow"><?= h($slide['eyebrow'] ?? 'Lady J Football Academy') ?></div>
							<h2><?= h($slide['title'] ?? '') ?></h2>
							<p><?= h($slide['text'] ?? '') ?></p>
							<div class="hero-actions">
								<?php if (!empty($slide['button_1_label']) && !empty($slide['button_1_href'])): ?>
									<a class="btn btn-primary" href="<?= h($slide['button_1_href']) ?>"><?= h($slide['button_1_label']) ?></a>
								<?php endif; ?>
								<?php if (!empty($slide['button_2_label']) && !empty($slide['button_2_href'])): ?>
									<a class="btn btn-secondary" href="<?= h($slide['button_2_href']) ?>"><?= h($slide['button_2_label']) ?></a>
								<?php endif; ?>
							</div>
						</div>
						<div class="slider-visual">
							<img src="<?= h($slide['image'] ?? '') ?>" alt="<?= h($slide['title'] ?? 'Academy slide') ?>">
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<div class="slider-controls">
				<div class="slider-buttons">
					<button class="slider-button" type="button" data-slider-prev aria-label="Previous slide">‹</button>
					<button class="slider-button" type="button" data-slider-next aria-label="Next slide">›</button>
				</div>
				<div class="slider-dots" aria-label="Slider navigation">
					<?php foreach ($slides as $index => $_slide): ?>
						<button class="slider-dot <?= $index === 0 ? 'is-active' : '' ?>" type="button" data-slider-dot aria-label="Go to slide <?= h((string) ($index + 1)) ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_about(array $data): string
{
	$site = $data['site'];
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">About</div><h1 style="margin-top: 16px; max-width: none;">About Lady J Football Academy</h1><p><?= h($site['mission'] ?? '') ?></p></section>
	<section class="section grid-2"><div class="card"><div class="badge">Who we are</div><h3 style="margin-top: 12px;">A focused academy for young footballers</h3><p>Lady J Football Academy is built to help players improve every part of their game while learning discipline, teamwork, and confidence.</p></div><div class="card"><div class="badge">What we teach</div><h3 style="margin-top: 12px;">The full player pathway</h3><p>Technical drills, tactical awareness, fitness, match analysis, leadership, and personal development are part of the weekly rhythm.</p></div></section>
	<section class="section grid-3"><div class="card"><div class="badge">1</div><h3 style="margin-top: 12px;">Build skill</h3><p>Ball control, passing, finishing, and decision making.</p></div><div class="card"><div class="badge">2</div><h3 style="margin-top: 12px;">Build character</h3><p>Professional habits, respect, and leadership under pressure.</p></div><div class="card"><div class="badge">3</div><h3 style="margin-top: 12px;">Build opportunity</h3><p>Match exposure, player profiles, and performance tracking.</p></div></section>

function render_players(array $data): string
{
	$players = sorted_players($data['players']);
	$top = top_scorer($players);
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Players</div><h1 style="margin-top: 16px; max-width: none;">Our squad and the highest goal scorers</h1><p>Player profiles are stored without a database and can be updated from the admin portal, including photos, goals, and other details.</p></section>
	<?php if ($top): ?><section class="section card"><div class="badge">Top scorer</div><div class="score-row" style="margin-top: 14px;"><img class="avatar" src="<?= h(photo_src($top['photo'] ?? '', (string) $top['name'])) ?>" alt="<?= h($top['name'] ?? '') ?>"><div class="score-meta"><h3><?= h($top['name'] ?? '') ?></h3><p><?= h($top['position'] ?? '') ?> • Shirt <?= h($top['number'] ?? '') ?> • <?= h((string) ($top['goals'] ?? 0)) ?> goals</p><p><?= h($top['admin_notes'] ?? '') ?></p></div></div></section><?php endif; ?>
	<section class="section grid-4"><?php foreach ($players as $player): ?><?= player_card($player) ?><?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_leadership(array $data): string
{
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Team leadership</div><h1 style="margin-top: 16px; max-width: none;">The leadership behind the academy</h1><p>These are the people guiding training, logistics, welfare, and development.</p></section>
	<section class="section grid-3"><?php foreach ($data['leadership'] as $leader): ?><?= leadership_card($leader) ?><?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_partners(array $data): string
{
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Partner</div><h1 style="margin-top: 16px; max-width: none;">Organisations supporting the academy</h1><p>Partnerships help us create better access to equipment, media visibility, sponsorship, and player welfare.</p></section>
	<section class="section grid-3"><?php foreach ($data['partners'] as $partner): ?><?= partner_card($partner) ?><?php endforeach; ?></section>
	<?php return (string) ob_get_clean();
}

function render_contact(array $data): string
{
	$site = $data['site'];
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Contact</div><h1 style="margin-top: 16px; max-width: none;">Talk to Lady J Football Academy</h1><p>Reach out for trials, partnership requests, support, or player enrollment.</p></section>
	<section class="section grid-2"><div class="card"><div class="badge">Contact details</div><h3 style="margin-top: 12px;">Get in touch</h3><p style="margin-top: 10px;">Email: <?= h($site['contact_email'] ?? '') ?></p><p>Phone: <?= h($site['contact_phone'] ?? '') ?></p><p>Location: <?= h($site['address'] ?? '') ?></p></div><div class="card"><div class="badge">Send a message</div><form method="post" class="mini-list" style="margin-top: 14px;"><input type="hidden" name="action" value="contact_send"><div class="field"><label>Name</label><input name="name" required></div><div class="field"><label>Email</label><input name="email" type="email" required></div><div class="field"><label>Subject</label><input name="subject" required></div><div class="field"><label>Message</label><textarea name="message" required></textarea></div><div class="form-actions"><button class="btn btn-primary" type="submit">Send message</button></div></form></div></section>
	<?php return (string) ob_get_clean();
}

function render_donate(array $data): string
{
	$site = $data['site'];
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Donate</div><h1 style="margin-top: 16px; max-width: none;">Support the academy</h1><p><?= h($site['donate_text'] ?? '') ?></p></section>
	<section class="section grid-2"><div class="card"><div class="badge">Why donations matter</div><h3 style="margin-top: 12px;">Every contribution strengthens the squad</h3><p style="margin-top: 10px;">Funds support footballs, boots, training kits, medical support, travel, food, and match registration.</p></div><div class="card"><div class="badge">Donation interest form</div><form method="post" class="mini-list" style="margin-top: 14px;"><input type="hidden" name="action" value="donate_send"><div class="field"><label>Name</label><input name="name" required></div><div class="field"><label>Email</label><input name="email" type="email" required></div><div class="field"><label>Amount or support note</label><input name="amount" placeholder="e.g. 50,000 NGN or boots sponsor" required></div><div class="field"><label>Message</label><textarea name="message" placeholder="How would you like to support the team?"></textarea></div><div class="form-actions"><button class="btn btn-primary" type="submit">Register support</button></div></form></div></section>
	<?php return (string) ob_get_clean();
}

function render_login(string $role, ?string $note = null): string
{
	$roleLabel = $role === 'admin' ? 'Admin Portal' : 'Player Portal';
	$demoLines = [
		'admin' => 'Demo admin: admin@ladyjfc.com / Admin@12345',
		'player' => 'Demo player: amina.bello / Player@12345',
		'parent' => 'Demo parent: parent.bello / Parent@12345',
		'coach' => 'Demo coach: coach.janet / Coach@12345',
	];
	$roleLabel = match ($role) {
		'parent' => 'Parent Portal',
		'coach' => 'Coach Portal',
		'admin' => 'Admin Portal',
		default => 'Player Portal',
	};
	ob_start(); ?>
	<section class="login-wrap"><div class="panel page-hero"><div class="eyebrow"><?= h($roleLabel) ?></div><h1 style="margin-top: 16px; max-width: none;">Login to continue</h1><p>Choose your access type and sign in using the storage-backed account system.</p><?php if ($note): ?><div class="spacer"></div><div class="notice danger"><?= h($note) ?></div><?php endif; ?><form method="post" class="mini-list" style="margin-top: 18px;"><input type="hidden" name="action" value="login"><input type="hidden" name="role" value="<?= h($role) ?>"><div class="field"><label>Username or email</label><input name="username" required></div><div class="field"><label>Password</label><input name="password" type="password" required></div><div class="form-actions"><button class="btn btn-primary" type="submit">Login</button></div></form><div class="spacer"></div><p class="muted">Demo admin: admin@ladyjfc.com / Admin@12345</p><p class="muted">Demo players: amina.bello / Player@12345</p></div></section>
	<section class="section grid-2">
		<div class="card"><div class="badge">Quick access</div><div class="mini-list" style="margin-top: 14px;"><div class="mini-row"><span><a href="?page=login&role=player">Player Login</a></span><span><i class="fa-solid fa-user"></i></span></div><div class="mini-row"><span><a href="?page=login&role=parent">Parent Login</a></span><span><i class="fa-solid fa-user-group"></i></span></div><div class="mini-row"><span><a href="?page=login&role=coach">Coach Login</a></span><span><i class="fa-solid fa-whistle"></i></span></div><div class="mini-row"><span><a href="?page=login&role=admin">Admin Login</a></span><span><i class="fa-solid fa-shield-halved"></i></span></div></div></div>
		<div class="card"><div class="badge">Demo accounts</div><div class="mini-list" style="margin-top: 14px;"><?php foreach ($demoLines as $line): ?><div class="mini-row"><span><?= h($line) ?></span></div><?php endforeach; ?></div></div>
	</section>
	<?php return (string) ob_get_clean();
}

function render_player_portal(array $data, array $user): string
{
	$player = null;
	if (!empty($user['player_id'])) {
		$player = find_by_id($data['players'], (string) $user['player_id']);
	}
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Player login area</div><h1 style="margin-top: 16px; max-width: none;">Welcome back, <?= h($user['name'] ?? 'Player') ?></h1><p>This dashboard shows the full details entered by the admin portal, including goals, appearances, notes, and your profile image.</p></section>
	<?php if ($player): ?><section class="section split"><div class="card"><div class="score-row"><img class="avatar" src="<?= h(photo_src($player['photo'] ?? '', (string) ($player['name'] ?? 'Player'))) ?>" alt="<?= h($player['name'] ?? '') ?>"><div class="score-meta"><div class="badge">Player profile</div><h3><?= h($player['name'] ?? '') ?></h3><p><?= h($player['position'] ?? '') ?> • Shirt <?= h($player['number'] ?? '') ?></p></div></div><div class="spacer"></div><div class="mini-list"><div class="mini-row"><span>Goals</span><strong><?= h((string) ($player['goals'] ?? 0)) ?></strong></div><div class="mini-row"><span>Assists</span><strong><?= h((string) ($player['assists'] ?? 0)) ?></strong></div><div class="mini-row"><span>Appearances</span><strong><?= h((string) ($player['appearances'] ?? 0)) ?></strong></div><div class="mini-row"><span>Nationality</span><strong><?= h($player['nationality'] ?? '') ?></strong></div><div class="mini-row"><span>Joined</span><strong><?= h($player['joined'] ?? '') ?></strong></div></div></div><div class="card"><div class="badge">Admin notes</div><h3 style="margin-top: 12px;">Your development details</h3><p style="margin-top: 10px; white-space: pre-wrap;"><?= h($player['admin_notes'] ?? 'No notes yet.') ?></p><div class="spacer"></div><div class="badge">Bio</div><p style="margin-top: 10px; white-space: pre-wrap;"><?= h($player['bio'] ?? 'No bio yet.') ?></p></div></section><?php else: ?><section class="section card"><div class="notice danger">No player profile is linked to your account yet. Ask the admin to connect your login to a player record.</div></section><?php endif; ?>
	<?php return (string) ob_get_clean();
}

function render_admin_portal(array $data, array $user, ?string $editingPlayerId = null, ?string $editingLeaderId = null, ?string $editingPartnerId = null): string
{
	$players = sorted_players($data['players']);
	$playerToEdit = $editingPlayerId ? find_by_id($data['players'], $editingPlayerId) : null;
	$leaderToEdit = $editingLeaderId ? find_by_id($data['leadership'], $editingLeaderId) : null;
	$partnerToEdit = $editingPartnerId ? find_by_id($data['partners'], $editingPartnerId) : null;
	$top = top_scorer($players);
	$goalChartPlayers = array_slice($players, 0, 5);
	$attendanceLabels = array_map(static fn (array $row): string => (string) ($row['player_name'] ?? ''), $data['attendance'] ?? []);
	$attendanceValues = array_map(static fn (array $row): int => (int) ($row['present'] ?? 0), $data['attendance'] ?? []);
	ob_start(); ?>
	<section class="panel page-hero"><div class="eyebrow">Admin portal</div><h1 style="margin-top: 16px; max-width: none;">Manage players, photos, leadership, and partners</h1><p>Everything here is stored in JSON through the built-in storage helper, so no database is needed.</p></section>
	<section class="section grid-4"><div class="card"><div class="badge">Roster</div><strong style="display:block; margin-top: 10px; font-size: 1.8rem;"><?= h((string) count($players)) ?></strong><p>Total players</p></div><div class="card"><div class="badge">Goals</div><strong style="display:block; margin-top: 10px; font-size: 1.8rem;"><?= h((string) total_goals($players)) ?></strong><p>Goals recorded</p></div><div class="card"><div class="badge">Messages</div><strong style="display:block; margin-top: 10px; font-size: 1.8rem;"><?= h((string) count($data['messages'])) ?></strong><p>Contact messages</p></div><div class="card"><div class="badge">Donations</div><strong style="display:block; margin-top: 10px; font-size: 1.8rem;"><?= h((string) count($data['donations'])) ?></strong><p>Donation requests</p></div></section>
	<section class="section grid-2">
		<div class="card">
			<div class="badge">Goals chart</div>
			<canvas id="adminGoalsChart" height="220"></canvas>
		</div>
		<div class="card">
			<div class="badge">Attendance chart</div>
			<canvas id="adminAttendanceChart" height="220"></canvas>
		</div>
	</section>
	<?php if ($top): ?><section class="section card"><div class="badge">Current top scorer</div><div class="score-row" style="margin-top: 14px;"><img class="avatar" src="<?= h(photo_src($top['photo'] ?? '', (string) $top['name'])) ?>" alt="<?= h($top['name'] ?? '') ?>"><div class="score-meta"><h3><?= h($top['name'] ?? '') ?></h3><p><?= h($top['position'] ?? '') ?> • <?= h((string) ($top['goals'] ?? 0)) ?> goals</p><p><?= h($top['admin_notes'] ?? '') ?></p></div></div></section><?php endif; ?>
	<section class="section grid-2"><div class="card"><div class="badge"><?= $playerToEdit ? 'Edit player' : 'Add player' ?></div><form method="post" enctype="multipart/form-data" class="mini-list" style="margin-top: 14px;"><input type="hidden" name="action" value="admin_save_player"><input type="hidden" name="player_id" value="<?= h($playerToEdit['id'] ?? '') ?>"><div class="form-grid"><div class="field"><label>Name</label><input name="name" value="<?= h($playerToEdit['name'] ?? '') ?>" required></div><div class="field"><label>Username</label><input name="username" value="<?= h($playerToEdit['username'] ?? '') ?>" required></div><div class="field"><label>Password <?= $playerToEdit ? '(leave blank to keep existing)' : '' ?></label><input name="password" type="password"></div><div class="field"><label>Position</label><input name="position" value="<?= h($playerToEdit['position'] ?? '') ?>" required></div><div class="field"><label>Shirt Number</label><input name="number" value="<?= h($playerToEdit['number'] ?? '') ?>"></div><div class="field"><label>Nationality</label><input name="nationality" value="<?= h($playerToEdit['nationality'] ?? '') ?>"></div><div class="field"><label>Goals</label><input name="goals" type="number" min="0" value="<?= h((string) ($playerToEdit['goals'] ?? 0)) ?>"></div><div class="field"><label>Assists</label><input name="assists" type="number" min="0" value="<?= h((string) ($playerToEdit['assists'] ?? 0)) ?>"></div><div class="field"><label>Appearances</label><input name="appearances" type="number" min="0" value="<?= h((string) ($playerToEdit['appearances'] ?? 0)) ?>"></div><div class="field"><label>Joined date</label><input name="joined" type="date" value="<?= h($playerToEdit['joined'] ?? date('Y-m-d')) ?>"></div></div><div class="field"><label>Bio</label><textarea name="bio"><?= h($playerToEdit['bio'] ?? '') ?></textarea></div><div class="field"><label>Admin notes</label><textarea name="admin_notes"><?= h($playerToEdit['admin_notes'] ?? '') ?></textarea></div><div class="field"><label>Status</label><input name="status" value="<?= h($playerToEdit['status'] ?? 'active') ?>"></div><div class="field"><label>Upload photo</label><input name="photo" type="file" accept="image/*"></div><div class="field"><label><input type="checkbox" name="featured" value="1" <?= !empty($playerToEdit['featured']) ? 'checked' : '' ?>> Featured on the website</label></div><div class="form-actions"><button class="btn btn-primary" type="submit"><?= $playerToEdit ? 'Update player' : 'Create player' ?></button></div></form></div><div class="card"><div class="badge">Roster management</div><div class="table-wrap" style="margin-top: 14px;"><table><thead><tr><th>Player</th><th>Goals</th><th>Role</th><th>Actions</th></tr></thead><tbody><?php foreach ($players as $player): ?><tr><td><?= h($player['name'] ?? '') ?><br><span class="muted"><?= h($player['position'] ?? '') ?></span></td><td><?= h((string) ($player['goals'] ?? 0)) ?></td><td><?= h($player['status'] ?? 'active') ?></td><td><a class="btn btn-secondary" href="?page=admin&edit_player=<?= h($player['id'] ?? '') ?>">Edit</a><form method="post" style="display:inline; margin-left: 8px;" onsubmit="return confirm('Delete this player?');"><input type="hidden" name="action" value="admin_delete_player"><input type="hidden" name="player_id" value="<?= h($player['id'] ?? '') ?>"><button class="btn btn-secondary" type="submit">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></section>
	<section class="section grid-2"><div class="card"><div class="badge"><?= $leaderToEdit ? 'Edit leadership' : 'Add leadership' ?></div><form method="post" enctype="multipart/form-data" class="mini-list" style="margin-top: 14px;"><input type="hidden" name="action" value="admin_save_leadership"><input type="hidden" name="leader_id" value="<?= h($leaderToEdit['id'] ?? '') ?>"><div class="field"><label>Name</label><input name="name" value="<?= h($leaderToEdit['name'] ?? '') ?>" required></div><div class="field"><label>Role</label><input name="role" value="<?= h($leaderToEdit['role'] ?? '') ?>" required></div><div class="field"><label>Bio</label><textarea name="bio"><?= h($leaderToEdit['bio'] ?? '') ?></textarea></div><div class="field"><label>Photo</label><input name="photo" type="file" accept="image/*"></div><div class="form-actions"><button class="btn btn-primary" type="submit"><?= $leaderToEdit ? 'Update leadership' : 'Add leadership' ?></button></div></form></div><div class="card"><div class="badge">Leadership list</div><div class="mini-list" style="margin-top: 14px;"><?php foreach ($data['leadership'] as $leader): ?><div class="mini-row"><span><?= h($leader['name'] ?? '') ?> - <?= h($leader['role'] ?? '') ?></span><a class="btn btn-secondary" href="?page=admin&edit_leader=<?= h($leader['id'] ?? '') ?>">Edit</a></div><?php endforeach; ?></div></div></section>
	<section class="section grid-2"><div class="card"><div class="badge"><?= $partnerToEdit ? 'Edit partner' : 'Add partner' ?></div><form method="post" class="mini-list" style="margin-top: 14px;"><input type="hidden" name="action" value="admin_save_partner"><input type="hidden" name="partner_id" value="<?= h($partnerToEdit['id'] ?? '') ?>"><div class="field"><label>Name</label><input name="name" value="<?= h($partnerToEdit['name'] ?? '') ?>" required></div><div class="field"><label>Category</label><input name="category" value="<?= h($partnerToEdit['category'] ?? '') ?>" required></div><div class="field"><label>Website</label><input name="website" value="<?= h($partnerToEdit['website'] ?? '') ?>"></div><div class="field"><label>Description</label><textarea name="description"><?= h($partnerToEdit['description'] ?? '') ?></textarea></div><div class="form-actions"><button class="btn btn-primary" type="submit"><?= $partnerToEdit ? 'Update partner' : 'Add partner' ?></button></div></form></div><div class="card"><div class="badge">Partner list</div><div class="mini-list" style="margin-top: 14px;"><?php foreach ($data['partners'] as $partner): ?><div class="mini-row"><span><?= h($partner['name'] ?? '') ?> - <?= h($partner['category'] ?? '') ?></span><a class="btn btn-secondary" href="?page=admin&edit_partner=<?= h($partner['id'] ?? '') ?>">Edit</a></div><?php endforeach; ?></div></div></section>
	<section class="section grid-2"><div class="card"><div class="badge">Contact messages</div><div class="mini-list" style="margin-top: 14px;"><?php foreach (array_reverse($data['messages']) as $message): ?><div class="mini-row" style="align-items:flex-start; flex-direction:column;"><span><strong><?= h($message['name'] ?? '') ?></strong> • <?= h($message['email'] ?? '') ?></span><span><?= h($message['subject'] ?? '') ?></span><span class="muted"><?= h($message['message'] ?? '') ?></span></div><?php endforeach; ?><?php if (!$data['messages']): ?><p class="muted">No contact messages yet.</p><?php endif; ?></div></div><div class="card"><div class="badge">Donation interest</div><div class="mini-list" style="margin-top: 14px;"><?php foreach (array_reverse($data['donations']) as $donation): ?><div class="mini-row" style="align-items:flex-start; flex-direction:column;"><span><strong><?= h($donation['name'] ?? '') ?></strong> • <?= h($donation['email'] ?? '') ?></span><span><?= h($donation['amount'] ?? '') ?></span><span class="muted"><?= h($donation['message'] ?? '') ?></span></div><?php endforeach; ?><?php if (!$data['donations']): ?><p class="muted">No donation requests yet.</p><?php endif; ?></div></div></section>
	<script>
	(() => {
		if (!window.Chart) return;
		const goalsCanvas = document.getElementById('adminGoalsChart');
		const attendanceCanvas = document.getElementById('adminAttendanceChart');
		if (goalsCanvas) {
			new Chart(goalsCanvas, {
				type: 'bar',
				data: {
					labels: <?= json_encode(array_map(static fn (array $player): string => (string) ($player['name'] ?? ''), $goalChartPlayers), JSON_UNESCAPED_SLASHES) ?>,
					datasets: [{ label: 'Goals', data: <?= json_encode(array_map(static fn (array $player): int => (int) ($player['goals'] ?? 0), $goalChartPlayers), JSON_UNESCAPED_SLASHES) ?>, backgroundColor: '#19559A' }],
				},
				options: { responsive: true, plugins: { legend: { display: false } } }
			});
		}
		if (attendanceCanvas) {
			new Chart(attendanceCanvas, {
				type: 'doughnut',
				data: {
					labels: <?= json_encode($attendanceLabels, JSON_UNESCAPED_SLASHES) ?>,
					datasets: [{ data: <?= json_encode($attendanceValues, JSON_UNESCAPED_SLASHES) ?>, backgroundColor: ['#111B33', '#19559A', '#69961B'] }],
				},
				options: { responsive: true }
			});
		}
	})();
	</script>
	<?php return (string) ob_get_clean();
}

ensure_directory(STORAGE_DIR);
ensure_directory(UPLOAD_DIR);

$data = load_app_data();
$user = current_user($data);
$page = strtolower((string) ($_GET['page'] ?? 'home'));
$flash = consume_flash();
$loginError = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

$GLOBALS['site_address'] = $data['site']['address'] ?? '';
$GLOBALS['site_email'] = $data['site']['contact_email'] ?? '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
	$action = (string) ($_POST['action'] ?? '');

	if ($action === 'logout') {
		session_unset();
		session_destroy();
		session_start();
		set_flash('You have been logged out.');
		redirect_to('home');
	}

	if ($action === 'login') {
		$username = trim((string) ($_POST['username'] ?? ''));
		$password = (string) ($_POST['password'] ?? '');
		$role = (string) ($_POST['role'] ?? 'player');
		$found = null;
		foreach ($data['users'] as $account) {
			$matchesUsername = strtolower((string) ($account['username'] ?? '')) === strtolower($username);
			$matchesRole = ($account['role'] ?? '') === $role;
			if ($matchesUsername && $matchesRole && password_verify($password, (string) ($account['password_hash'] ?? ''))) {
				$found = $account;
				break;
			}
		}
		if ($found) {
			$_SESSION['user_id'] = $found['id'];
			set_flash('Welcome back, ' . ($found['name'] ?? 'user') . '.');
			$targetRole = (string) ($found['role'] ?? 'player');
			redirect_to(in_array($targetRole, ['admin', 'player', 'parent', 'coach'], true) ? $targetRole : 'player');
		}
		$_SESSION['login_error'] = 'Invalid credentials or role mismatch.';
		redirect_to('login', ['role' => $role]);
	}

	$user = current_user($data);

	if ($action === 'contact_send') {
		$data['messages'][] = [
			'id' => uuid('msg'),
			'name' => trim((string) ($_POST['name'] ?? '')),
			'email' => trim((string) ($_POST['email'] ?? '')),
			'subject' => trim((string) ($_POST['subject'] ?? '')),
			'message' => trim((string) ($_POST['message'] ?? '')),
			'created_at' => now(),
		];
		save_app_data($data);
		set_flash('Thank you. Your message has been sent.');
		redirect_to('contact');
	}

	if ($action === 'donate_send') {
		$data['donations'][] = [
			'id' => uuid('don'),
			'name' => trim((string) ($_POST['name'] ?? '')),
			'email' => trim((string) ($_POST['email'] ?? '')),
			'amount' => trim((string) ($_POST['amount'] ?? '')),
			'message' => trim((string) ($_POST['message'] ?? '')),
			'created_at' => now(),
		];
		save_app_data($data);
		set_flash('Donation request recorded. We will follow up soon.');
		redirect_to('donate');
	}

	if ($action === 'register_player') {
		$data['registrations'][] = [
			'id' => uuid('reg'),
			'name' => trim((string) ($_POST['name'] ?? '')),
			'email' => trim((string) ($_POST['email'] ?? '')),
			'phone' => trim((string) ($_POST['phone'] ?? '')),
			'position' => trim((string) ($_POST['position'] ?? '')),
			'age_group' => trim((string) ($_POST['age_group'] ?? '')),
			'message' => trim((string) ($_POST['message'] ?? '')),
			'created_at' => now(),
		];
		save_app_data($data);
		set_flash('Registration received. We will review it soon.');
		redirect_to('register');
	}

	if (in_array($action, ['admin_save_player', 'admin_delete_player', 'admin_save_leadership', 'admin_save_partner'], true)) {
		require_role($user, 'admin');
	}

	if ($action === 'admin_save_player') {
		$playerId = trim((string) ($_POST['player_id'] ?? ''));
		$name = trim((string) ($_POST['name'] ?? ''));
		$username = trim((string) ($_POST['username'] ?? ''));
		$password = (string) ($_POST['password'] ?? '');
		$position = trim((string) ($_POST['position'] ?? ''));
		$number = trim((string) ($_POST['number'] ?? ''));
		$goals = normalize_int($_POST['goals'] ?? 0);
		$assists = normalize_int($_POST['assists'] ?? 0);
		$appearances = normalize_int($_POST['appearances'] ?? 0);
		$nationality = trim((string) ($_POST['nationality'] ?? ''));
		$joined = trim((string) ($_POST['joined'] ?? date('Y-m-d')));
		$bio = trim((string) ($_POST['bio'] ?? ''));
		$adminNotes = trim((string) ($_POST['admin_notes'] ?? ''));
		$status = trim((string) ($_POST['status'] ?? 'active'));
		$featured = isset($_POST['featured']) ? 1 : 0;
		$existingPlayer = $playerId !== '' ? find_by_id($data['players'], $playerId) : null;
		$photo = upload_image('photo', $existingPlayer['photo'] ?? null);
		if ($playerId === '') {
			$playerId = uuid('player');
		}
		$userIndex = null;
		$playerUser = null;
		foreach ($data['users'] as $index => $account) {
			if (($account['player_id'] ?? null) === $playerId) {
				$userIndex = $index;
				$playerUser = $account;
				break;
			}
		}
		if (!$playerUser) {
			foreach ($data['users'] as $index => $account) {
				if (($account['username'] ?? '') === $username && ($account['role'] ?? '') === 'player') {
					$userIndex = $index;
					$playerUser = $account;
					break;
				}
			}
		}
		if ($password === '' && !$playerUser) {
			$password = 'Player@12345';
		}
		$playerRecord = [
			'id' => $playerId,
			'name' => $name,
			'username' => $username,
			'position' => $position,
			'number' => $number,
			'goals' => $goals,
			'assists' => $assists,
			'appearances' => $appearances,
			'nationality' => $nationality,
			'joined' => $joined,
			'bio' => $bio,
			'admin_notes' => $adminNotes,
			'photo' => $photo ?? '',
			'status' => $status,
			'featured' => $featured,
			'user_id' => $playerUser['id'] ?? uuid('user-player'),
		];
		$playerIndex = find_index_by_id($data['players'], $playerId);
		if ($playerIndex === null) {
			$data['players'][] = $playerRecord;
		} else {
			$data['players'][$playerIndex] = $playerRecord;
		}
		$passwordHash = $playerUser['password_hash'] ?? null;
		if ($password !== '') {
			$passwordHash = password_hash($password, PASSWORD_DEFAULT);
		}
		if (!$passwordHash) {
			$passwordHash = password_hash('Player@12345', PASSWORD_DEFAULT);
		}
		$accountRecord = [
			'id' => $playerRecord['user_id'],
			'role' => 'player',
			'name' => $name,
			'username' => $username,
			'password_hash' => $passwordHash,
			'player_id' => $playerId,
		];
		if ($userIndex === null) {
			$data['users'][] = $accountRecord;
		} else {
			$data['users'][$userIndex] = $accountRecord;
		}
		save_app_data($data);
		set_flash('Player saved successfully.');
		redirect_to('admin');
	}

	if ($action === 'admin_delete_player') {
		$playerId = trim((string) ($_POST['player_id'] ?? ''));
		$playerIndex = find_index_by_id($data['players'], $playerId);
		$player = $playerIndex !== null ? $data['players'][$playerIndex] : null;
		if ($playerIndex !== null) {
			unset($data['players'][$playerIndex]);
			$data['players'] = array_values($data['players']);
		}
		foreach ($data['users'] as $index => $account) {
			if (($account['player_id'] ?? null) === $playerId) {
				unset($data['users'][$index]);
			}
		}
		$data['users'] = array_values($data['users']);
		if (!empty($player['photo']) && is_file(PROJECT_ROOT . '/' . $player['photo'])) {
			@unlink(PROJECT_ROOT . '/' . $player['photo']);
		}
		save_app_data($data);
		set_flash('Player deleted.');
		redirect_to('admin');
	}

	if ($action === 'admin_save_leadership') {
		$leaderId = trim((string) ($_POST['leader_id'] ?? ''));
		$existing = $leaderId !== '' ? find_by_id($data['leadership'], $leaderId) : null;
		$photo = upload_image('photo', $existing['photo'] ?? null);
		$record = [
			'id' => $leaderId !== '' ? $leaderId : uuid('lead'),
			'name' => trim((string) ($_POST['name'] ?? '')),
			'role' => trim((string) ($_POST['role'] ?? '')),
			'bio' => trim((string) ($_POST['bio'] ?? '')),
			'photo' => $photo ?? '',
		];
		$index = $leaderId !== '' ? find_index_by_id($data['leadership'], $leaderId) : null;
		if ($index === null) {
			$data['leadership'][] = $record;
		} else {
			$data['leadership'][$index] = $record;
		}
		save_app_data($data);
		set_flash('Leadership entry saved.');
		redirect_to('admin');
	}

	if ($action === 'admin_save_partner') {
		$partnerId = trim((string) ($_POST['partner_id'] ?? ''));
		$record = [
			'id' => $partnerId !== '' ? $partnerId : uuid('partner'),
			'name' => trim((string) ($_POST['name'] ?? '')),
			'category' => trim((string) ($_POST['category'] ?? '')),
			'website' => trim((string) ($_POST['website'] ?? '')),
			'description' => trim((string) ($_POST['description'] ?? '')),
		];
		$index = $partnerId !== '' ? find_index_by_id($data['partners'], $partnerId) : null;
		if ($index === null) {
			$data['partners'][] = $record;
		} else {
			$data['partners'][$index] = $record;
		}
		save_app_data($data);
		set_flash('Partner saved.');
		redirect_to('admin');
	}
}

$data = load_app_data();
$user = current_user($data);
$flash = consume_flash();
$page = strtolower((string) ($_GET['page'] ?? 'home'));
$loginError = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

if ($page === 'logout') {
	session_unset();
	session_destroy();
	session_start();
	set_flash('You have been logged out.');
	redirect_to('home');
}

if ($page === 'admin') {
	require_role($user, 'admin');
}

if ($page === 'login' && $user) {
	$targetRole = (string) ($user['role'] ?? 'player');
	redirect_to(in_array($targetRole, ['admin', 'player', 'parent', 'coach'], true) ? $targetRole : 'player');
}

if ($page === 'player' && (!$user || ($user['role'] ?? '') !== 'player')) {
	if ($user && ($user['role'] ?? '') === 'admin') {
		$content = render_login('player', 'Admin accounts cannot open the player portal. Use the roster instead.');
		layout('Player Login', 'player', $content, $user, $flash);
		exit;
	}
	$content = render_login('player', $loginError ? (string) $loginError : null);
	layout('Player Login', 'login', $content, $user, $flash);
	exit;
}

$title = 'Home';
$active = $page;
$content = '';

switch ($page) {
	case 'teams':
		$title = 'Teams';
		$content = render_teams($data);
		break;
	case 'gallery':
		$title = 'Gallery';
		$content = render_gallery($data);
		break;
	case 'fixtures':
		$title = 'Fixtures & Results';
		$content = render_fixtures($data);
		break;
	case 'news':
		$title = 'News & Blog';
		$content = render_news($data);
		break;
	case 'register':
		$title = 'Player Registration';
		$content = render_register($data);
		break;
	case 'sponsors':
		$title = 'Sponsors';
		$content = render_sponsors($data);
		break;
	case 'faqs':
		$title = 'FAQs';
		$content = render_faqs($data);
		break;
	case 'about':
		$title = 'About';
		$content = render_about($data);
		break;
	case 'players':
		$title = 'Players';
		$content = render_players($data);
		break;
	case 'leadership':
		$title = 'Team Leadership';
		$content = render_leadership($data);
		break;
	case 'partners':
		$title = 'Partner';
		$content = render_partners($data);
		break;
	case 'contact':
		$title = 'Contact';
		$content = render_contact($data);
		break;
	case 'donate':
		$title = 'Donate';
		$content = render_donate($data);
		break;
	case 'player':
		$title = 'Player Portal';
		$content = render_player_portal($data, $user ?? []);
		break;
	case 'parent':
		$title = 'Parent Portal';
		$content = render_parent_portal($data, $user ?? []);
		break;
	case 'coach':
		$title = 'Coach Portal';
		$content = render_coach_portal($data, $user ?? []);
		break;
	case 'admin':
		$title = 'Admin Portal';
		$content = render_admin_portal(
			$data,
			$user ?? [],
			(string) ($_GET['edit_player'] ?? ''),
			(string) ($_GET['edit_leader'] ?? ''),
			(string) ($_GET['edit_partner'] ?? '')
		);
		break;
	case 'login':
		$title = 'Login';
		$content = render_login((string) ($_GET['role'] ?? 'player'), $loginError ? (string) $loginError : null);
		break;
	case 'home':
	default:
		$title = 'Home';
		$content = render_home($data);
		$active = 'home';
		break;
}

ensure_directory(STORAGE_DIR);
ensure_directory(UPLOAD_DIR);

$GLOBALS['site_address'] = $data['site']['address'] ?? '';
$GLOBALS['site_email'] = $data['site']['contact_email'] ?? '';

layout($title, $active, $content, $user, $flash);
