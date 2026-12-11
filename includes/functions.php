<?php
declare(strict_types=1);

// Cadangan jika ekstensi mbstring tidak aktif (di XAMPP biasanya sudah aktif).
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $s): int { return preg_match_all('/./us', $s) ?: 0; }
}
if (!function_exists('mb_substr')) {
    function mb_substr(string $s, int $start, ?int $len = null): string
    {
        preg_match_all('/./us', $s, $m);
        return implode('', array_slice($m[0], $start, $len));
    }
}

const STATUS_ABSENSI = ['Hadir', 'Izin', 'Tidak Hadir'];

function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'); }
function redirect(string $path): void { header('Location: ' . url($path)); exit; }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }

function flash_set(string $type, string $msg): void { $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg]; }
function flash_get(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    $sesi = (string)($_SESSION['csrf'] ?? '');
    if ($sesi === '' || !hash_equals($sesi, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Kembali dan muat ulang halaman.');
    }
}

function inv(array $errors, string $k): string { return isset($errors[$k]) ? ' is-invalid' : ''; }
function err(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<div class="invalid-feedback">' . e($errors[$k]) . '</div>' : '';
}

function valid_date(string $d): bool
{
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x !== false && $x->format('Y-m-d') === $d;
}
function valid_time(string $t): bool { return (bool)preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $t); }
function norm_time(string $t): string { return strlen($t) === 5 ? $t . ':00' : $t; }
function jam(string $t): string { return substr($t, 0, 5); }

function tgl_indo(string $d): string
{
    $bln = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function status_badge(string $s): string
{
    $cls = ['Hadir' => 'success', 'Izin' => 'warning', 'Tidak Hadir' => 'danger'][$s] ?? 'secondary';
    return '<span class="badge text-bg-' . $cls . '">' . e($s) . '</span>';
}
