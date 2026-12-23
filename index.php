<?php
declare(strict_types=1);

session_start();

// Ubah PIN pengelola di bawah ini sebelum dipakai online di hosting
const UPLOAD_PIN = 'desadroid2026';

$baseDir = __DIR__;
$flashSuccess = '';
$flashError = '';

function loadEnvFile(array $paths): array
{
    $env = [];
    foreach ($paths as $path) {
        if (!$path || !@file_exists($path) || !@is_readable($path)) {
            continue;
        }
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            continue;
        }
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $val] = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if ($key !== '' && !array_key_exists($key, $env)) {
                $env[$key] = $val;
            }
        }
    }
    return $env;
}

function findVendorAutoload(string $baseDir): ?string
{
    $candidates = [
        $baseDir . '/vendor/autoload.php',
        dirname($baseDir) . '/vendor/autoload.php',
        dirname($baseDir) . '/desadroid/portofolio perusahaan/vendor/autoload.php',
    ];
    foreach ($candidates as $path) {
        if (is_file($path)) {
            return $path;
        }
    }
    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'send_email_smtp') {
        header('Content-Type: application/json; charset=utf-8');
        if (empty($_SESSION['catalog_unlocked'])) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Buka Mode Pengelola (masukkan PIN di tombol + Upload ZIP) terlebih dahulu untuk mengirim email langsung via SMTP.']);
            exit;
        }

        $to = trim((string) ($_POST['email'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        $ctaUrl = trim((string) ($_POST['cta_url'] ?? ''));

        if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $to . $subject)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Alamat email tujuan atau subjek tidak valid.']);
            exit;
        }

        if ($message === '' || $subject === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Subjek dan isi pesan wajib diisi.']);
            exit;
        }

        $autoload = findVendorAutoload($baseDir);
        if ($autoload === null) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Library PHPMailer (vendor/autoload.php) tidak ditemukan di server.']);
            exit;
        }

        $env = loadEnvFile([
            '/home/desq9421/apikey/.env',
            '/home/desadroi/apikey/.env',
            $baseDir . '/.env',
            dirname($baseDir) . '/.env',
            dirname($baseDir) . '/desadroid/portofolio perusahaan/.env',
        ]);

        $pick = static fn(string $k, string $d = ''): string => ($env[$k] ?? '') !== '' ? (string) $env[$k] : ((getenv($k) !== false && getenv($k) !== '') ? (string) getenv($k) : $d);
        $smtpPass = $pick('SMTP_PASS', '');
        if ($smtpPass === '') {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'SMTP_PASS tidak ditemukan di /home/desq9421/apikey/.env.']);
            exit;
        }

        require_once $autoload;
        $port = (int) $pick('SMTP_PORT', '465');
        $secure = strtolower($pick('SMTP_SECURE', $port === 587 ? 'tls' : 'ssl'));
        $fromEmail = $pick('SMTP_FROM_EMAIL', $pick('SMTP_USER', 'consulting@desadroid.com'));
        $fromName = $pick('SMTP_FROM_NAME', 'Desadroid Consulting');
        $replyTo = $pick('SMTP_REPLY_TO', $fromEmail);

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->CharSet = 'UTF-8';
            $mail->isSMTP();
            $mail->Host = $pick('SMTP_HOST', 'mail.desadroid.com');
            $mail->SMTPAuth = true;
            $mail->Username = $pick('SMTP_USER', 'consulting@desadroid.com');
            $mail->Password = $smtpPass;
            $mail->Port = $port;
            if ($secure === 'ssl') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($secure === 'tls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            }
            $mail->Timeout = 15;
            $mail->setFrom($fromEmail, $fromName);
            $mail->addReplyTo($replyTo, $fromName);
            $mail->addAddress($to);

            $safeMsg = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
            $safeCta = htmlspecialchars($ctaUrl, ENT_QUOTES, 'UTF-8');
            $refId = date('YmdHis') . '-' . random_int(1000, 9999);
            $year = date('Y');
            $ctaBlock = $safeCta !== '' ? "<div style=\"margin-top:28px;text-align:center;\"><a href=\"{$safeCta}\" style=\"display:inline-block;padding:13px 28px;background:#1f5fe0;color:#ffffff;text-decoration:none;border-radius:999px;font-weight:700;font-size:14px;\">Lihat Pratinjau Website</a></div>" : '';

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = "<!DOCTYPE html><html lang=\"id\"><head><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\"></head><body style=\"font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background-color:#f8fafc;margin:0;padding:0;\"><div style=\"padding:36px 18px;background-color:#f8fafc;\"><div style=\"max-width:600px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 6px 18px rgba(15,23,42,0.08);border:1px solid #e2e8f0;\"><div style=\"background:linear-gradient(135deg,#0b1a3a 0%,#0f172a 100%);padding:28px 36px;text-align:center;\"><h1 style=\"color:#ffffff;margin:0;font-size:24px;font-weight:700;letter-spacing:0.5px;\">Desadroid <span style=\"color:#3b82f6;\">Consulting</span></h1><p style=\"color:#94a3b8;margin:6px 0 0;font-size:12px;letter-spacing:1px;text-transform:uppercase;\">IT Consultant &middot; Software &amp; IoT Solutions</p></div><div style=\"padding:36px;color:#334155;font-size:15px;line-height:1.8;word-break:break-word;\">{$safeMsg}{$ctaBlock}</div><div style=\"background-color:#f1f5f9;padding:22px 36px;text-align:center;color:#64748b;font-size:13px;border-top:1px solid #e2e8f0;\"><strong>Desadroid Consulting</strong><br><a href=\"https://desadroid.com\" style=\"color:#1f5fe0;text-decoration:none;font-weight:600;\">desadroid.com</a> &middot; <a href=\"mailto:consulting@desadroid.com\" style=\"color:#1f5fe0;text-decoration:none;font-weight:600;\">consulting@desadroid.com</a><br><br>&copy; {$year} Desadroid Consulting.<div style=\"font-size:11px;color:#94a3b8;margin-top:10px;\">Ref: {$refId}</div></div></div></div></body></html>";
            $mail->AltBody = $message . "\n\n--\nDesadroid Consulting\nhttps://desadroid.com\nRef: {$refId}";
            $mail->send();

            echo json_encode(['success' => true, 'message' => "Email berhasil dikirim dari {$fromEmail} ke {$to}!"]);
        } catch (\Throwable $ex) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Gagal mengirim email: ' . $ex->getMessage()]);
        }
        exit;
    }

    if ($action === 'unlock') {
        $pin = trim((string) ($_POST['pin'] ?? ''));
        if (hash_equals(UPLOAD_PIN, $pin)) {
            $_SESSION['catalog_unlocked'] = true;
            $flashSuccess = 'Mode pengelola aktif. Anda sekarang bisa mengunggah file .zip.';
        } else {
            $flashError = 'PIN salah. Silakan coba lagi.';
        }
    } elseif ($action === 'lock') {
        unset($_SESSION['catalog_unlocked']);
        $flashSuccess = 'Mode pengelola dikunci kembali.';
    } elseif ($action === 'delete_project') {
        if (empty($_SESSION['catalog_unlocked'])) {
            $flashError = 'Silakan masukkan PIN pengelola terlebih dahulu untuk menghapus proyek.';
        } else {
            $targetFolder = trim((string) ($_POST['folder'] ?? ''));
            if ($targetFolder === '' || !preg_match('/^[a-z0-9\-_]+$/i', $targetFolder)) {
                $flashError = 'Nama folder tidak valid.';
            } else {
                $realBase = realpath($baseDir);
                $realTarget = realpath($baseDir . DIRECTORY_SEPARATOR . $targetFolder);
                if ($realBase === false || $realTarget === false || !is_dir($realTarget) || dirname($realTarget) !== $realBase) {
                    $flashError = 'Folder proyek tidak ditemukan.';
                } else {
                    $it = new RecursiveDirectoryIterator($realTarget, RecursiveDirectoryIterator::SKIP_DOTS);
                    $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
                    foreach ($files as $file) {
                        if ($file->isDir()) {
                            rmdir($file->getRealPath());
                        } else {
                            unlink($file->getRealPath());
                        }
                    }
                    rmdir($realTarget);
                    $flashSuccess = "Proyek /{$targetFolder}/ berhasil dihapus.";
                }
            }
        }
    } elseif ($action === 'upload_zip') {
        if (empty($_SESSION['catalog_unlocked'])) {
            $flashError = 'Silakan masukkan PIN pengelola terlebih dahulu.';
        } elseif (!class_exists('ZipArchive')) {
            $flashError = 'Ekstensi PHP ZipArchive tidak aktif di server ini.';
        } elseif (!isset($_FILES['project_zip']) || $_FILES['project_zip']['error'] !== UPLOAD_ERR_OK) {
            $flashError = 'Gagal mengunggah file .zip. Pastikan ukuran file tidak melebihi batas server.';
        } else {
            $origName = (string) $_FILES['project_zip']['name'];
            $tmpPath = (string) $_FILES['project_zip']['tmp_name'];
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

            if ($ext !== 'zip') {
                $flashError = 'File harus berformat .zip.';
            } else {
                $rawFolder = trim((string) ($_POST['folder_name'] ?? ''));
                if ($rawFolder === '') {
                    $rawFolder = pathinfo($origName, PATHINFO_FILENAME);
                }

                $folderSlug = trim((string) preg_replace('/[^a-z0-9\-_]+/', '-', strtolower($rawFolder)), '-_');
                if ($folderSlug === '' || str_starts_with($folderSlug, '.')) {
                    $flashError = 'Nama folder tidak valid.';
                } else {
                    $zip = new ZipArchive();
                    if ($zip->open($tmpPath) !== true) {
                        $flashError = 'File .zip rusak atau tidak dapat dibuka.';
                    } else {
                        // Deteksi apakah semua file berada di dalam 1 folder pembungkus
                        $topPrefixes = [];
                        $validEntries = [];
                        $allowedExt = ['html', 'htm', 'css', 'js', 'svg', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'woff', 'woff2', 'ttf', 'ico', 'json', 'txt'];

                        for ($i = 0; $i < $zip->numFiles; $i++) {
                            $statName = str_replace('\\', '/', (string) $zip->getNameIndex($i));
                            if ($statName === '' || str_starts_with($statName, '__MACOSX/') || str_contains($statName, '../') || str_starts_with($statName, '/')) {
                                continue;
                            }
                            if (str_ends_with($statName, '/')) {
                                continue;
                            }

                            $fileExt = strtolower(pathinfo($statName, PATHINFO_EXTENSION));
                            if (!in_array($fileExt, $allowedExt, true)) {
                                continue;
                            }

                            $parts = explode('/', $statName, 2);
                            if (count($parts) === 2) {
                                $topPrefixes[$parts[0]] = true;
                            } else {
                                $topPrefixes[''] = true;
                            }

                            $validEntries[] = ['index' => $i, 'name' => $statName];
                        }

                        if (empty($validEntries)) {
                            $flashError = 'Tidak ada file web statis (HTML/CSS/JS/gambar) yang valid di dalam .zip.';
                        } else {
                            $stripPrefix = '';
                            if (count($topPrefixes) === 1) {
                                $onlyKey = array_key_first($topPrefixes);
                                if ($onlyKey !== '') {
                                    $stripPrefix = $onlyKey . '/';
                                }
                            }

                            $targetDir = $baseDir . DIRECTORY_SEPARATOR . $folderSlug;
                            if (!is_dir($targetDir)) {
                                mkdir($targetDir, 0755, true);
                            }

                            $extractedCount = 0;
                            foreach ($validEntries as $item) {
                                $relPath = $item['name'];
                                if ($stripPrefix !== '' && str_starts_with($relPath, $stripPrefix)) {
                                    $relPath = substr($relPath, strlen($stripPrefix));
                                }
                                if ($relPath === '') {
                                    continue;
                                }

                                $destPath = $targetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
                                $destParent = dirname($destPath);
                                if (!is_dir($destParent)) {
                                    mkdir($destParent, 0755, true);
                                }

                                $stream = $zip->getStream($item['name']);
                                if ($stream !== false) {
                                    $out = fopen($destPath, 'wb');
                                    if ($out !== false) {
                                        stream_copy_to_stream($stream, $out);
                                        fclose($out);
                                        $extractedCount++;
                                    }
                                    fclose($stream);
                                }
                            }

                            $flashSuccess = "Berhasil mengekstrak {$extractedCount} file ke folder /{$folderSlug}/.";
                        }
                        $zip->close();
                    }
                }
            }
        }
    }
}

$isUnlocked = !empty($_SESSION['catalog_unlocked']);

// Pindai seluruh folder proyek yang memiliki index.html / index.php
$entries = scandir($baseDir) ?: [];
$projects = [];

foreach ($entries as $entry) {
    if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
        continue;
    }

    $fullPath = $baseDir . DIRECTORY_SEPARATOR . $entry;
    if (!is_dir($fullPath)) {
        continue;
    }

    $indexFile = null;
    if (is_file($fullPath . DIRECTORY_SEPARATOR . 'index.html')) {
        $indexFile = $fullPath . DIRECTORY_SEPARATOR . 'index.html';
    } elseif (is_file($fullPath . DIRECTORY_SEPARATOR . 'index.php')) {
        $indexFile = $fullPath . DIRECTORY_SEPARATOR . 'index.php';
    }

    if ($indexFile === null) {
        continue;
    }

    $html = file_get_contents($indexFile) ?: '';
    $title = ucwords(str_replace(['-', '_'], ' ', $entry));
    $description = 'Halaman usaha lokal di folder ' . $entry . '.';

    if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $titleMatch)) {
        $parsedTitle = trim(html_entity_decode(strip_tags($titleMatch[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($parsedTitle !== '') {
            $title = $parsedTitle;
        }
    }

    if (preg_match('/<meta[^>]+name=["\']description["\'][^>]+content=["\'](.*?)["\']/is', $html, $descMatch)
        || preg_match('/<meta[^>]+content=["\'](.*?)["\'][^>]+name=["\']description["\']/is', $html, $descMatch)) {
        $parsedDesc = trim(html_entity_decode($descMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($parsedDesc !== '') {
            $description = $parsedDesc;
        }
    }

    $projects[] = [
        'folder' => $entry,
        'title' => $title,
        'description' => $description,
        'updated' => date('d M Y, H:i', filemtime($indexFile) ?: time()),
    ];
}

usort($projects, static fn(array $a, array $b): int => strcmp($a['folder'], $b['folder']));

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>iklan.desadroid.com — Katalog Halaman Usaha</title>
  <link rel="icon" type="image/svg+xml" href="favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />
  <style>
    :root {
      --bg: #f7f4ee;
      --surface: #ffffff;
      --text: #1f1b18;
      --muted: #5f564f;
      --accent: #9f3e22;
      --accent-hover: #833119;
      --green: #1f6f4a;
      --green-hover: #18583b;
      --border: rgba(31, 27, 24, 0.12);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
      background-color: var(--bg);
      color: var(--text);
      line-height: 1.6;
    }

    .container {
      width: min(1060px, 92%);
      margin: 0 auto;
      padding: 2.5rem 0 4rem;
    }

    .topbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: flex-end;
      gap: 1.25rem;
      padding-bottom: 1.35rem;
      border-bottom: 1px solid var(--border);
      margin-bottom: 1.5rem;
    }

    .eyebrow {
      margin: 0 0 0.35rem;
      font-size: 0.78rem;
      font-weight: 700;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      color: var(--accent);
    }

    h1 {
      margin: 0;
      font-family: "Fraunces", Georgia, serif;
      font-size: clamp(1.6rem, 3vw, 2.15rem);
      line-height: 1.2;
    }

    .topbar-right {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 0.75rem;
    }

    .count-note {
      font-size: 0.88rem;
      color: var(--muted);
      font-weight: 600;
    }

    .alert {
      padding: 0.85rem 1.1rem;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 1.25rem;
    }

    .alert-success {
      background-color: #e8f5ee;
      color: #165437;
      border: 1px solid rgba(22, 84, 55, 0.2);
    }

    .alert-error {
      background-color: #fdecea;
      color: #8f2419;
      border: 1px solid rgba(143, 36, 25, 0.2);
    }

    .upload-panel {
      background-color: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1.35rem 1.5rem;
      margin-bottom: 1.5rem;
    }

    .upload-panel[hidden] {
      display: none;
    }

    .upload-panel h2 {
      margin: 0 0 0.35rem;
      font-family: "Fraunces", Georgia, serif;
      font-size: 1.2rem;
    }

    .upload-panel > p {
      margin: 0 0 1rem;
      font-size: 0.88rem;
      color: var(--muted);
    }

    .form-inline {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      align-items: flex-end;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
      flex: 1 1 200px;
    }

    .field label {
      font-size: 0.8rem;
      font-weight: 600;
    }

    .field input {
      padding: 0.58rem 0.8rem;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: inherit;
      font-size: 0.9rem;
      background-color: var(--bg);
      color: var(--text);
    }

    .toolbar {
      display: flex;
      flex-wrap: wrap;
      gap: 0.85rem;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
    }

    .search-input {
      width: min(380px, 100%);
      padding: 0.65rem 0.9rem;
      border: 1px solid var(--border);
      border-radius: 8px;
      background-color: var(--surface);
      font-family: inherit;
      font-size: 0.92rem;
      color: var(--text);
      outline: none;
    }

    .search-input:focus {
      border-color: var(--accent);
    }

    .back-link {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--muted);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.25rem;
    }

    .card {
      background-color: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1.35rem 1.4rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 1rem;
    }

    .folder-path {
      display: inline-block;
      font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
      font-size: 0.78rem;
      color: var(--accent);
      background-color: #f9efe9;
      padding: 0.2rem 0.55rem;
      border-radius: 6px;
      margin-bottom: 0.55rem;
    }

    .card h2 {
      margin: 0 0 0.4rem;
      font-family: "Fraunces", Georgia, serif;
      font-size: 1.18rem;
      line-height: 1.28;
    }

    .card p {
      margin: 0;
      font-size: 0.88rem;
      color: var(--muted);
    }

    .card-footer {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.65rem;
      padding-top: 0.85rem;
      border-top: 1px solid var(--border);
    }

    .updated {
      font-size: 0.75rem;
      color: var(--muted);
    }

    .actions {
      display: flex;
      flex-wrap: wrap;
      gap: 0.45rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.35rem;
      padding: 0.48rem 0.85rem;
      border-radius: 7px;
      font-family: inherit;
      font-size: 0.82rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid transparent;
    }

    .btn-primary {
      background-color: var(--accent);
      color: #ffffff;
    }

    .btn-primary:hover {
      background-color: var(--accent-hover);
    }

    .btn-wa {
      background-color: var(--green);
      color: #ffffff;
    }

    .btn-wa:hover {
      background-color: var(--green-hover);
    }

    .btn-danger {
      background-color: transparent;
      color: #a1261b;
      border-color: rgba(161, 38, 27, 0.3);
    }

    .btn-danger:hover {
      background-color: #fdecea;
      border-color: #a1261b;
    }

    .btn-outline {
      background-color: transparent;
      color: var(--text);
      border-color: var(--border);
    }

    .btn-outline:hover {
      border-color: var(--accent);
      color: var(--accent);
    }

    /* WA Modal */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background-color: rgba(31, 27, 24, 0.55);
      display: grid;
      place-items: center;
      padding: 1rem;
      z-index: 100;
    }

    .modal-backdrop[hidden] {
      display: none;
    }

    .modal-box {
      width: min(480px, 100%);
      background-color: var(--surface);
      border-radius: 14px;
      padding: 1.5rem;
      box-shadow: 0 20px 48px rgba(0, 0, 0, 0.2);
    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }

    .modal-head h3 {
      margin: 0;
      font-family: "Fraunces", Georgia, serif;
      font-size: 1.2rem;
    }

    .close-btn {
      background: none;
      border: none;
      font-size: 1.35rem;
      cursor: pointer;
      color: var(--muted);
    }

    .modal-form {
      display: grid;
      gap: 0.9rem;
    }

    .modal-form textarea {
      width: 100%;
      padding: 0.65rem 0.8rem;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: inherit;
      font-size: 0.88rem;
      background-color: var(--bg);
      color: var(--text);
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 0.6rem;
    }

    .tpl-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 0.4rem;
    }

    .tpl-pill {
      background-color: var(--bg);
      border: 1px solid var(--border);
      color: var(--muted);
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 600;
      padding: 0.36rem 0.72rem;
      border-radius: 999px;
      cursor: pointer;
    }

    .tpl-pill.active {
      background-color: var(--accent);
      border-color: var(--accent);
      color: #ffffff;
    }

    @media (max-width: 720px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <header class="topbar">
      <div>
        <p class="eyebrow">iklan.desadroid.com</p>
        <h1>Katalog Halaman Usaha Lokal</h1>
      </div>
      <div class="topbar-right">
        <span class="count-note">
          Total: <span id="visibleCount"><?= count($projects) ?></span> proyek
        </span>
        <button type="button" class="btn btn-outline" id="toggleUploadBtn">
          + Upload ZIP Proyek
        </button>
      </div>
    </header>

    <?php if ($flashSuccess !== ''): ?>
      <div class="alert alert-success"><?= e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
      <div class="alert alert-error"><?= e($flashError) ?></div>
    <?php endif; ?>

    <!-- Upload ZIP Panel -->
    <section class="upload-panel" id="uploadPanel" <?= ($flashSuccess !== '' || $flashError !== '' || $isUnlocked) ? '' : 'hidden' ?>>
      <?php if (!$isUnlocked): ?>
        <h2>Masuk Mode Pengelola</h2>
        <p>Masukkan PIN pengelola untuk mengunggah dan mengekstrak file <code>.zip</code> langsung menjadi website baru.</p>
        <form method="post" class="form-inline">
          <input type="hidden" name="action" value="unlock" />
          <div class="field">
            <label for="pinInput">PIN Pengelola</label>
            <input type="password" id="pinInput" name="pin" placeholder="Masukkan PIN..." required />
          </div>
          <button type="submit" class="btn btn-primary">Buka Akses Upload</button>
        </form>
      <?php else: ?>
        <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:0.5rem;">
          <h2 style="margin:0;">Upload &amp; Ekstrak Proyek (.zip)</h2>
          <form method="post" style="margin:0;">
            <input type="hidden" name="action" value="lock" />
            <button type="submit" class="btn btn-outline" style="font-size:0.76rem; padding:0.3rem 0.65rem;">Kunci Akses</button>
          </form>
        </div>
        <p>Pilih file <code>.zip</code> berisi website statis (<code>index.html</code>, CSS, JS, gambar). Jika di dalam zip ada folder pembungkus, otomatis dirapikan.</p>
        <form method="post" enctype="multipart/form-data" class="form-inline">
          <input type="hidden" name="action" value="upload_zip" />
          <div class="field">
            <label for="zipFile">File Proyek (.zip)</label>
            <input type="file" id="zipFile" name="project_zip" accept=".zip" required />
          </div>
          <div class="field">
            <label for="folderName">Nama Folder URL (Opsional)</label>
            <input type="text" id="folderName" name="folder_name" placeholder="Kosongkan = ikut nama file zip" />
          </div>
          <button type="submit" class="btn btn-primary">Upload &amp; Ekstrak</button>
        </form>
      <?php endif; ?>
    </section>

    <div class="toolbar">
      <input
        type="search"
        id="searchInput"
        class="search-input"
        placeholder="Cari nama usaha atau nama folder..."
        aria-label="Cari proyek"
      />
      <a href="https://desadroid.com" class="back-link">desadroid.com</a>
    </div>

    <div class="grid" id="projectGrid">
      <?php foreach ($projects as $project): ?>
        <article
          class="card project-card"
          data-search="<?= e(strtolower($project['title'] . ' ' . $project['folder'] . ' ' . $project['description'])) ?>"
        >
          <div>
            <span class="folder-path">/<?= e($project['folder']) ?>/</span>
            <h2><?= e($project['title']) ?></h2>
            <p><?= e($project['description']) ?></p>
          </div>
          <div class="card-footer">
            <span class="updated">Update: <?= e($project['updated']) ?></span>
            <div class="actions">
              <button
                type="button"
                class="btn btn-outline copy-btn"
                data-folder="<?= e($project['folder']) ?>"
              >
                Salin Link
              </button>
              <button
                type="button"
                class="btn btn-wa wa-btn"
                data-folder="<?= e($project['folder']) ?>"
                data-title="<?= e($project['title']) ?>"
              >
                Kirim WA
              </button>
              <a href="./<?= e($project['folder']) ?>/" class="btn btn-primary">
                Buka Web
              </a>
              <?php if ($isUnlocked): ?>
                <form method="post" style="margin:0;" onsubmit="return confirm('Yakin hapus folder /<?= e($project['folder']) ?>/ beserta seluruh filenya?');">
                  <input type="hidden" name="action" value="delete_project" />
                  <input type="hidden" name="folder" value="<?= e($project['folder']) ?>" />
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Quick Send WhatsApp Modal -->
  <div class="modal-backdrop" id="waModal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="waModalTitle">
      <div class="modal-head">
        <h3 id="waModalTitle">Kirim Link Website via WhatsApp</h3>
        <button type="button" class="close-btn" id="closeModalBtn" aria-label="Tutup">&times;</button>
      </div>
      <form id="waSendForm" class="modal-form">
        <div class="form-inline">
          <div class="field">
            <label for="waTargetPhone">No. WhatsApp Tujuan (Opsional)</label>
            <input type="tel" id="waTargetPhone" placeholder="08123456789" />
          </div>
          <div class="field">
            <label for="targetEmail">Email Tujuan (Opsional)</label>
            <input type="email" id="targetEmail" placeholder="owner@usaha.com" />
          </div>
        </div>
        <div class="field">
          <label>Pilih Gaya Bahasa Template</label>
          <div class="tpl-pills" id="tplPills">
            <button type="button" class="tpl-pill active" data-tpl="santai">Santai &amp; Ramah</button>
            <button type="button" class="tpl-pill" data-tpl="formal">Sopan &amp; Rapi</button>
            <button type="button" class="tpl-pill" data-tpl="singkat">Singkat</button>
            <button type="button" class="tpl-pill" data-tpl="custom">Tulis Sendiri</button>
          </div>
        </div>
        <div class="field">
          <label for="waPitchText">Isi Pesan (Bebas Diedit)</label>
          <textarea id="waPitchText" rows="6" required></textarea>
        </div>
        <div id="emailSendStatus" style="font-size:0.84rem; display:none;"></div>
        <div class="modal-actions">
          <button type="button" class="btn btn-outline" id="cancelWaBtn">Batal</button>
          <button type="button" class="btn btn-outline" id="sendEmailBtn" title="Kirim langsung via SMTP consulting@desadroid.com (perlu Mode Pengelola)">Kirim Email (SMTP)</button>
          <button type="submit" class="btn btn-wa">Buka WhatsApp &amp; Kirim</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Toggle upload panel
    const toggleUploadBtn = document.getElementById("toggleUploadBtn");
    const uploadPanel = document.getElementById("uploadPanel");
    if (toggleUploadBtn && uploadPanel) {
      toggleUploadBtn.addEventListener("click", () => {
        if (uploadPanel.hasAttribute("hidden")) {
          uploadPanel.removeAttribute("hidden");
        } else {
          uploadPanel.setAttribute("hidden", "");
        }
      });
    }

    // Search filter
    const searchInput = document.getElementById("searchInput");
    const cards = document.querySelectorAll(".project-card");
    const visibleCount = document.getElementById("visibleCount");

    if (searchInput) {
      searchInput.addEventListener("input", () => {
        const query = searchInput.value.trim().toLowerCase();
        let shown = 0;

        cards.forEach((card) => {
          const haystack = card.dataset.search || "";
          const match = haystack.includes(query);
          card.style.display = match ? "" : "none";
          if (match) shown += 1;
        });

        visibleCount.textContent = String(shown);
      });
    }

    // Copy link
    document.querySelectorAll(".copy-btn").forEach((btn) => {
      btn.addEventListener("click", async () => {
        const folder = btn.dataset.folder;
        const targetUrl = `https://iklan.desadroid.com/${folder}/`;
        const originalText = btn.textContent;

        try {
          await navigator.clipboard.writeText(targetUrl);
          btn.textContent = "Tersalin!";
        } catch {
          btn.textContent = targetUrl;
        }

        setTimeout(() => {
          btn.textContent = originalText;
        }, 1600);
      });
    });

    // Quick Send WA Modal with selectable templates
    const waModal = document.getElementById("waModal");
    const waTargetPhone = document.getElementById("waTargetPhone");
    const waPitchText = document.getElementById("waPitchText");
    const waSendForm = document.getElementById("waSendForm");
    const closeModalBtn = document.getElementById("closeModalBtn");
    const cancelWaBtn = document.getElementById("cancelWaBtn");
    const tplPills = document.querySelectorAll(".tpl-pill");

    let currentProject = { title: "", url: "" };

    function buildWaTemplate(type, title, url) {
      if (type === "formal") {
        return `Selamat pagi/siang Bapak/Ibu pengelola ${title}.\n\nSaya Fahmi Febriansyah dari Desadroid (https://desadroid.com), konsultan dan pengembang web di Bogor. Sebagai perkenalan, kami membuatkan pratinjau halaman profil online untuk ${title} yang dapat diakses melalui tautan berikut:\n${url}\n\nApabila berkenan digunakan atau memerlukan penyesuaian data, foto, maupun kontak resmi, silakan balas pesan ini atau hubungi kami melalui email consulting@desadroid.com. Terima kasih atas waktunya.`;
      }
      if (type === "singkat") {
        return `Halo Bapak/Ibu pengelola ${title}, saya Fahmi dari Desadroid (desadroid.com). Izin share contoh website profil untuk ${title} yang sudah kami siapkan:\n${url}\n\nSilakan dicek tampilannya ya—kalau berkenan dipakai atau ada yang mau disesuaikan, kabari saja.`;
      }
      if (type === "custom") {
        return `${url}`;
      }
      return `Assalamualaikum / Halo Bapak/Ibu pengelola ${title},\n\nPerkenalkan saya Fahmi Febriansyah dari Desadroid (https://desadroid.com), tim pengembang web lokal di Bogor. Kebetulan kami buatkan contoh website profil untuk ${title} supaya makin rapi saat dibagikan ke pelanggan:\n${url}\n\nSilakan dilihat-lihat dulu ya, tidak ada kewajiban apa-apa. Kalau sekiranya cocok dan ingin dipakai atau disesuaikan isinya, kabari saya di sini atau via email consulting@desadroid.com. Terima kasih!`;
    }

    function closeWaModal() {
      waModal.setAttribute("hidden", "");
    }

    tplPills.forEach((pill) => {
      pill.addEventListener("click", () => {
        tplPills.forEach((p) => p.classList.remove("active"));
        pill.classList.add("active");
        waPitchText.value = buildWaTemplate(pill.dataset.tpl, currentProject.title, currentProject.url);
      });
    });

    document.querySelectorAll(".wa-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        const folder = btn.dataset.folder;
        const title = btn.dataset.title.split(" — ")[0];
        const url = `https://iklan.desadroid.com/${folder}/`;

        currentProject = { title, url };
        tplPills.forEach((p) => p.classList.remove("active"));
        tplPills[0].classList.add("active");

        waPitchText.value = buildWaTemplate("santai", title, url);
        waTargetPhone.value = "";
        if (targetEmail) targetEmail.value = "";
        if (emailSendStatus) emailSendStatus.style.display = "none";
        waModal.removeAttribute("hidden");
        waTargetPhone.focus();
      });
    });

    closeModalBtn.addEventListener("click", closeWaModal);
    cancelWaBtn.addEventListener("click", closeWaModal);
    waModal.addEventListener("click", (e) => {
      if (e.target === waModal) closeWaModal();
    });

    const sendEmailBtn = document.getElementById("sendEmailBtn");
    const targetEmail = document.getElementById("targetEmail");
    const emailSendStatus = document.getElementById("emailSendStatus");
    if (sendEmailBtn) {
      sendEmailBtn.addEventListener("click", async () => {
        const to = targetEmail ? targetEmail.value.trim() : "";
        if (!to) {
          emailSendStatus.style.display = "block";
          emailSendStatus.style.color = "#8f2419";
          emailSendStatus.textContent = "Isi kolom Email Tujuan terlebih dahulu.";
          targetEmail.focus();
          return;
        }

        const origLabel = sendEmailBtn.textContent;
        sendEmailBtn.disabled = true;
        sendEmailBtn.textContent = "Mengirim...";
        emailSendStatus.style.display = "block";
        emailSendStatus.style.color = "#5f564f";
        emailSendStatus.textContent = "Menghubungkan ke SMTP consulting@desadroid.com...";

        try {
          const body = new FormData();
          body.append("action", "send_email_smtp");
          body.append("email", to);
          body.append("subject", `Pratinjau Website untuk ${currentProject.title} — Desadroid`);
          body.append("message", waPitchText.value.trim());
          body.append("cta_url", currentProject.url);

          const res = await fetch(window.location.href, { method: "POST", body });
          const data = await res.json();

          if (data.success) {
            emailSendStatus.style.color = "#165437";
            emailSendStatus.textContent = data.message;
          } else {
            emailSendStatus.style.color = "#8f2419";
            emailSendStatus.textContent = data.error || "Gagal mengirim email.";
          }
        } catch {
          emailSendStatus.style.color = "#8f2419";
          emailSendStatus.textContent = "Terjadi kesalahan jaringan saat mengirim email.";
        } finally {
          sendEmailBtn.disabled = false;
          sendEmailBtn.textContent = origLabel;
        }
      });
    }

    waSendForm.addEventListener("submit", (e) => {
      e.preventDefault();
      let phone = waTargetPhone.value.replace(/[^0-9]/g, "");
      if (phone.startsWith("0")) {
        phone = "62" + phone.slice(1);
      }

      const encoded = encodeURIComponent(waPitchText.value.trim());
      const waUrl = phone ? `https://wa.me/${phone}?text=${encoded}` : `https://wa.me/?text=${encoded}`;
      window.open(waUrl, "_blank", "noopener,noreferrer");
      closeWaModal();
    });
  </script>
</body>
</html>
