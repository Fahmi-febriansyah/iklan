<?php
declare(strict_types=1);

$baseDir = __DIR__;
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
      width: min(1040px, 92%);
      margin: 0 auto;
      padding: 2.75rem 0 4rem;
    }

    .topbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: flex-end;
      gap: 1.25rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid var(--border);
      margin-bottom: 1.75rem;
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

    .count-note {
      font-size: 0.9rem;
      color: var(--muted);
      font-weight: 600;
    }

    .toolbar {
      display: flex;
      flex-wrap: wrap;
      gap: 0.85rem;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.75rem;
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
      font-size: 1.2rem;
      line-height: 1.28;
    }

    .card p {
      margin: 0;
      font-size: 0.89rem;
      color: var(--muted);
    }

    .card-footer {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 0.75rem;
      padding-top: 0.85rem;
      border-top: 1px solid var(--border);
    }

    .updated {
      font-size: 0.76rem;
      color: var(--muted);
    }

    .actions {
      display: flex;
      gap: 0.5rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.48rem 0.9rem;
      border-radius: 7px;
      font-family: inherit;
      font-size: 0.84rem;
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

    .btn-outline {
      background-color: transparent;
      color: var(--text);
      border-color: var(--border);
    }

    .btn-outline:hover {
      border-color: var(--accent);
      color: var(--accent);
    }

    .empty {
      padding: 2rem;
      background-color: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      color: var(--muted);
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
      <div class="count-note">
        Total: <span id="visibleCount"><?= count($projects) ?></span> proyek terdeteksi
      </div>
    </header>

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

    <?php if (empty($projects)): ?>
      <div class="empty">
        Belum ada folder proyek yang terdeteksi. Buat subfolder baru berisi <code>index.html</code> untuk menampilkannya di sini secara otomatis.
      </div>
    <?php else: ?>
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
                <a href="./<?= e($project['folder']) ?>/" class="btn btn-primary">
                  Buka Web
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <script>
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
  </script>
</body>
</html>
