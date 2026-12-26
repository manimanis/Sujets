<?php
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$results = [];
$totalHits = 0;

if ($q !== '' && mb_strlen($q, 'UTF-8') >= 2) {
    $baseDir = realpath(__DIR__);
    $needle = mb_strtolower($q, 'UTF-8');

    for ($y = 2026; $y >= 2008; $y--) {
        $dir = $baseDir . '/' . $y;
        if (!is_dir($dir)) continue;
        $files = glob($dir . '/*theorique*.md') ?: [];
        sort($files);
        $prin = array_values(array_filter($files, fn($f) => !str_contains(basename($f), 'controle')));
        $ctrl = array_values(array_filter($files, fn($f) => str_contains(basename($f), 'controle')));

        foreach (array_merge($prin, $ctrl) as $fPath) {
            $content = file_get_contents($fPath);
            $lines = preg_split('/\r?\n/', $content);
            $snippets = [];
            $count = 0;

            foreach ($lines as $idx => $line) {
                if (str_contains($line, 'NAV_BAR')) continue;
                $lower = mb_strtolower($line, 'UTF-8');
                $pos = mb_strpos($lower, $needle, 0, 'UTF-8');
                if ($pos !== false) {
                    $count++;
                    if (count($snippets) < 4) {
                        $start = max(0, $pos - 55);
                        $slice = mb_substr($line, $start, 150, 'UTF-8');
                        $escaped = htmlspecialchars($slice, ENT_QUOTES, 'UTF-8');
                        $escapedNeedle = preg_quote(htmlspecialchars($q, ENT_QUOTES, 'UTF-8'), '/');
                        $highlighted = preg_replace('/(' . $escapedNeedle . ')/iu', '<mark>$1</mark>', $escaped);
                        $snippets[] = [
                            'line' => $idx + 1,
                            'html' => ($start > 0 ? '…' : '') . $highlighted . (mb_strlen($line, 'UTF-8') > $start + 150 ? '…' : ''),
                        ];
                    }
                }
            }

            if ($count > 0) {
                $name = basename($fPath);
                $isCtrl = str_contains($name, 'controle');
                $results[] = [
                    'year' => $y,
                    'rel' => $y . '/' . $name,
                    'label' => $y . ' — ' . ($isCtrl ? 'Session de contrôle' : 'Session principale'),
                    'count' => $count,
                    'snippets' => $snippets,
                ];
                $totalHits += $count;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche plein texte — Bac Tunisie</title>
    <style>
        :root {
            --bg: #0b1120;
            --surface: #131c31;
            --border: rgba(255, 255, 255, 0.1);
            --primary: #6366f1;
            --cyan: #22d3ee;
            --text: #e2e8f0;
            --muted: #94a3b8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 1.5rem 1rem 4rem;
            line-height: 1.55;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .topbar {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 0.75rem; margin-bottom: 1.5rem;
        }
        .btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.5rem 0.9rem; border-radius: 0.55rem; font-size: 0.85rem;
            font-weight: 600; text-decoration: none; color: #fff;
            background: var(--primary); border: 1px solid var(--primary); cursor: pointer;
        }
        .btn-sec { background: rgba(255,255,255,0.08); border-color: var(--border); }
        h1 { font-size: 1.65rem; margin: 0 0 1rem; color: #fff; }
        .search-form { display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .search-form input {
            flex: 1; min-width: 240px; padding: 0.7rem 1rem; border-radius: 0.65rem;
            background: var(--surface); border: 1px solid var(--border); color: #fff; font-size: 0.95rem;
        }
        .search-form input:focus { outline: none; border-color: var(--primary); }
        .suggestions { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-bottom: 1.5rem; }
        .chip {
            padding: 0.25rem 0.65rem; border-radius: 999px; font-size: 0.78rem;
            background: rgba(6, 182, 212, 0.12); border: 1px solid rgba(6, 182, 212, 0.3);
            color: var(--cyan); text-decoration: none; font-weight: 600;
        }
        .chip:hover { background: rgba(6, 182, 212, 0.25); }
        .meta { color: var(--muted); font-size: 0.9rem; margin-bottom: 1rem; }
        .result-card {
            background: var(--surface); border: 1px solid var(--border); border-radius: 0.85rem;
            padding: 1.1rem 1.25rem; margin-bottom: 0.9rem;
        }
        .result-head {
            display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
            gap: 0.5rem; margin-bottom: 0.6rem;
        }
        .result-title { font-size: 1.05rem; font-weight: 700; color: #a5b4fc; text-decoration: none; }
        .result-title:hover { text-decoration: underline; }
        .badge {
            font-size: 0.75rem; font-weight: 700; padding: 0.18rem 0.55rem; border-radius: 999px;
            background: rgba(99, 102, 241, 0.2); color: #c7d2fe; border: 1px solid rgba(99, 102, 241, 0.4);
        }
        .snippet {
            font-size: 0.86rem; color: #cbd5e1; padding: 0.35rem 0.65rem;
            border-left: 2px solid rgba(255,255,255,0.15); margin: 0.35rem 0;
            font-family: Consolas, monospace; overflow-x: auto;
        }
        .line-no { color: var(--muted); font-size: 0.75rem; margin-right: 0.5rem; }
        mark { background: #facc15; color: #0f172a; border-radius: 2px; padding: 0 2px; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <a href="index.php" class="btn">← Accueil</a>
            <a href="view.php?file=README.md" class="btn btn-sec">📋 README</a>
        </div>

        <h1>🔎 Recherche plein texte dans les sujets Markdown</h1>

        <form class="search-form" method="get" action="search.php">
            <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Ex : HAVING, ON DELETE CASCADE, mysqli_fetch_array, localStorage, CHECK…" autofocus>
            <button type="submit" class="btn">Rechercher</button>
        </form>

        <div class="suggestions">
            <?php foreach (['HAVING', 'GROUP BY', 'CHECK', 'ON DELETE CASCADE', 'GRANT', 'REVOKE', 'mysqli_fetch_array', 'querySelector', 'onchange', 'border-radius'] as $tag): ?>
                <a class="chip" href="search.php?q=<?= urlencode($tag) ?>"><?= htmlspecialchars($tag) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if ($q === ''): ?>
            <p class="meta">Saisissez un mot-clé SQL, HTML, CSS, JavaScript ou PHP (2 caractères minimum) ou cliquez sur une suggestion.</p>
        <?php elseif (mb_strlen($q, 'UTF-8') < 2): ?>
            <p class="meta">Veuillez saisir au moins 2 caractères.</p>
        <?php else: ?>
            <p class="meta"><b><?= count($results) ?></b> sujet<?= count($results) > 1 ? 's' : '' ?> trouvé<?= count($results) > 1 ? 's' : '' ?> (<b><?= $totalHits ?></b> occurrence<?= $totalHits > 1 ? 's' : '' ?>) pour « <b><?= htmlspecialchars($q) ?></b> ».</p>
            <?php foreach ($results as $r): ?>
                <div class="result-card">
                    <div class="result-head">
                        <a class="result-title" href="view.php?file=<?= urlencode($r['rel']) ?>"><?= htmlspecialchars($r['label']) ?></a>
                        <span class="badge"><?= $r['count'] ?> occurrence<?= $r['count'] > 1 ? 's' : '' ?></span>
                    </div>
                    <?php foreach ($r['snippets'] as $sn): ?>
                        <div class="snippet"><span class="line-no">L<?= $sn['line'] ?></span><?= $sn['html'] ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
