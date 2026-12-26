<?php
$requested = isset($_GET['file']) ? (string)$_GET['file'] : 'README.md';
$requested = str_replace('\\', '/', $requested);

$baseDir = realpath(__DIR__);
$targetPath = realpath($baseDir . '/' . $requested);

$isValid = (
    $targetPath !== false &&
    is_file($targetPath) &&
    strtolower(pathinfo($targetPath, PATHINFO_EXTENSION)) === 'md' &&
    str_starts_with(str_replace('\\', '/', $targetPath), str_replace('\\', '/', $baseDir) . '/')
);

if (!$isValid) {
    http_response_code(404);
    $markdownContent = "# Fichier introuvable\n\nLe fichier demandé (`" . htmlspecialchars($requested) . "`) n'est pas valide ou n'existe pas.";
    $relFile = '';
    $title = 'Fichier introuvable';
    $currentDir = '';
} else {
    $markdownContent = file_get_contents($targetPath);
    $relFile = ltrim(substr(str_replace('\\', '/', $targetPath), strlen(str_replace('\\', '/', $baseDir))), '/');
    $title = pathinfo($relFile, PATHINFO_BASENAME);
    $currentDir = dirname($relFile);
    if ($currentDir === '.') {
        $currentDir = '';
    }
}

// Build ordered list of all theoretical Markdown exams (2026 -> 2008) for the switcher
$navExams = [];
for ($y = 2026; $y >= 2008; $y--) {
    $dir = $baseDir . '/' . $y;
    if (!is_dir($dir)) continue;
    $files = glob($dir . '/*theorique*.md') ?: [];
    sort($files);
    $prin = array_values(array_filter($files, fn($f) => !str_contains(basename($f), 'controle')));
    $ctrl = array_values(array_filter($files, fn($f) => str_contains(basename($f), 'controle')));
    foreach (array_merge($prin, $ctrl) as $fPath) {
        $name = basename($fPath);
        $isCtrl = str_contains($name, 'controle');
        $navExams[] = [
            'year' => $y,
            'rel' => $y . '/' . $name,
            'label' => $y . ' — ' . ($isCtrl ? 'Contrôle' : 'Principale'),
        ];
    }
}

$currentIndex = -1;
foreach ($navExams as $idx => $ex) {
    if ($ex['rel'] === $relFile) {
        $currentIndex = $idx;
        break;
    }
}
$prevExam = ($currentIndex > 0) ? $navExams[$currentIndex - 1] : null;
$nextExam = ($currentIndex >= 0 && $currentIndex < count($navExams) - 1) ? $navExams[$currentIndex + 1] : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — Bac Tunisie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.10.0/build/styles/github-dark.min.css">
    <style>
        :root {
            --bg-color: #0b1120;
            --surface: #131c31;
            --surface-2: #1b2744;
            --border: rgba(255, 255, 255, 0.1);
            --primary: #6366f1;
            --cyan: #22d3ee;
            --emerald: #34d399;
            --amber: #fbbf24;
            --text-main: #e2e8f0;
            --text-heading: #ffffff;
            --text-muted: #94a3b8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.7;
            background-image:
                radial-gradient(at 10% 10%, rgba(99, 102, 241, 0.12) 0px, transparent 40%),
                radial-gradient(at 90% 15%, rgba(6, 182, 212, 0.08) 0px, transparent 35%);
            background-attachment: fixed;
            padding: 1.5rem 1rem 4rem;
        }

        .topbar {
            max-width: 1100px;
            margin: 0 auto 1.25rem;
            padding: 0.85rem 1.15rem;
            background: rgba(19, 28, 49, 0.9);
            border: 1px solid var(--border);
            border-radius: 0.85rem;
            backdrop-filter: blur(12px);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            position: sticky;
            top: 0.75rem;
            z-index: 20;
        }

        .topbar-left, .topbar-center, .topbar-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem;
        }

        .exam-select {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--cyan);
            background: rgba(6, 182, 212, 0.12);
            border: 1px solid rgba(6, 182, 212, 0.35);
            border-radius: 0.5rem;
            padding: 0.4rem 0.65rem;
            cursor: pointer;
            outline: none;
        }

        .exam-select option {
            background: #131c31;
            color: #f8fafc;
        }

        .btn-icon {
            padding: 0.42rem 0.62rem;
        }

        .btn-disabled {
            opacity: 0.35;
            pointer-events: none;
        }

        .file-pill {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8rem;
            color: var(--cyan);
            background: rgba(6, 182, 212, 0.12);
            border: 1px solid rgba(6, 182, 212, 0.3);
            padding: 0.3rem 0.65rem;
            border-radius: 0.45rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.42rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.25);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: #4f46e5;
        }

        .doc-container {
            max-width: 1100px;
            margin: 0 auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1rem;
            padding: 2.25rem 2.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
        }

        /* Markdown typography */
        .markdown-body h1, .markdown-body h2, .markdown-body h3, .markdown-body h4 {
            font-family: 'Outfit', sans-serif;
            color: var(--text-heading);
            margin-top: 1.6em;
            margin-bottom: 0.65em;
            line-height: 1.3;
        }

        .markdown-body h1 {
            font-size: 2rem;
            margin-top: 0.4em;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(99, 102, 241, 0.45);
        }

        .markdown-body h2 {
            font-size: 1.45rem;
            color: #a5b4fc;
            padding-bottom: 0.35rem;
            border-bottom: 1px solid var(--border);
        }

        .markdown-body h3 {
            font-size: 1.18rem;
            color: #67e8f9;
        }

        .markdown-body p {
            margin: 0.7em 0;
        }

        .markdown-body a {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 500;
        }

        .markdown-body a:hover {
            text-decoration: underline;
        }

        .markdown-body hr {
            border: none;
            border-top: 1px solid var(--border);
            margin: 1.8rem 0;
        }

        .markdown-body blockquote {
            margin: 1rem 0;
            padding: 0.85rem 1.15rem;
            background: rgba(99, 102, 241, 0.09);
            border-left: 4px solid var(--primary);
            border-radius: 0 0.5rem 0.5rem 0;
            color: #dbeafe;
        }

        .markdown-body blockquote p {
            margin: 0.25rem 0;
        }

        .markdown-body ul, .markdown-body ol {
            padding-left: 1.5rem;
            margin: 0.6rem 0;
        }

        .markdown-body li {
            margin: 0.28rem 0;
        }

        .markdown-body input[type="checkbox"] {
            transform: scale(1.1);
            margin-right: 0.45rem;
            accent-color: var(--primary);
        }

        .markdown-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.1rem 0;
            font-size: 0.9rem;
            display: block;
            overflow-x: auto;
        }

        .markdown-body table th,
        .markdown-body table td {
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 0.55rem 0.8rem;
            text-align: left;
            vertical-align: top;
        }

        .markdown-body table th {
            background: var(--surface-2);
            color: #ffffff;
            font-weight: 700;
        }

        .markdown-body table tr:nth-child(even) td {
            background: rgba(255, 255, 255, 0.025);
        }

        .markdown-body code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.86em;
            background: rgba(15, 23, 42, 0.85);
            color: #fde68a;
            padding: 0.15em 0.4em;
            border-radius: 0.3rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .markdown-body pre {
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 0.65rem;
            padding: 1rem 1.2rem;
            overflow-x: auto;
            margin: 1rem 0;
        }

        .markdown-body pre code {
            background: transparent;
            border: none;
            padding: 0;
            color: #e2e8f0;
            font-size: 0.84rem;
            line-height: 1.55;
        }

        .markdown-body pre code.hljs {
            background: transparent;
            padding: 0;
        }

        .code-lang-badge {
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.3rem;
            padding: 0.12rem 0.45rem;
            margin-bottom: 0.45rem;
        }

        .markdown-body u {
            text-decoration-color: var(--emerald);
            text-underline-offset: 3px;
        }

        .markdown-body img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 1rem auto;
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            background: #ffffff;
        }

        .fallback-pre {
            white-space: pre-wrap;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.86rem;
        }

        @media (max-width: 720px) {
            .doc-container { padding: 1.25rem; }
        }

        @media print {
            body { background: #fff; color: #000; padding: 0; }
            .topbar { display: none; }
            .doc-container {
                background: #fff;
                color: #000;
                border: none;
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            .markdown-body h1, .markdown-body h2, .markdown-body h3, .markdown-body table th { color: #000; }
            .markdown-body table th { background: #f1f5f9; }
            .markdown-body table th, .markdown-body table td { border-color: #94a3b8; }
            .markdown-body pre, .markdown-body code, .markdown-body .hljs { background: #f8fafc !important; color: #000 !important; border-color: #cbd5e1; }
            .markdown-body blockquote { background: #f8fafc; color: #000; border-left-color: #475569; }
            .markdown-body a { color: #0f172a; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="topbar-left">
            <a href="index.php" class="btn btn-primary">← Accueil</a>
            <a href="view.php?file=README.md" class="btn">📋 README</a>
        </div>
        <div class="topbar-center">
            <?php if ($prevExam): ?>
                <a href="view.php?file=<?= urlencode($prevExam['rel']) ?>" class="btn btn-icon" title="<?= htmlspecialchars($prevExam['label']) ?>">◀</a>
            <?php else: ?>
                <span class="btn btn-icon btn-disabled">◀</span>
            <?php endif; ?>
            <select class="exam-select" aria-label="Choisir un sujet" onchange="if(this.value) location.href='view.php?file='+encodeURIComponent(this.value)">
                <option value="README.md"<?= $relFile === 'README.md' ? ' selected' : '' ?>>📋 README.md (Index)</option>
                <?php foreach ($navExams as $ex): ?>
                    <option value="<?= htmlspecialchars($ex['rel']) ?>"<?= $relFile === $ex['rel'] ? ' selected' : '' ?>>
                        <?= htmlspecialchars($ex['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($nextExam): ?>
                <a href="view.php?file=<?= urlencode($nextExam['rel']) ?>" class="btn btn-icon" title="<?= htmlspecialchars($nextExam['label']) ?>">▶</a>
            <?php else: ?>
                <span class="btn btn-icon btn-disabled">▶</span>
            <?php endif; ?>
        </div>
        <div class="topbar-right">
            <?php if ($relFile !== ''): ?>
                <a href="<?= htmlspecialchars($relFile) ?>" download class="btn">⬇️ Télécharger .md</a>
            <?php endif; ?>
            <button type="button" class="btn" onclick="window.print()">🖨️ Imprimer</button>
        </div>
    </div>

    <main class="doc-container">
        <article id="content" class="markdown-body">
            <pre class="fallback-pre"><?= htmlspecialchars($markdownContent) ?></pre>
        </article>
    </main>

    <script id="raw-markdown" type="application/json"><?= json_encode($markdownContent, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script id="current-dir" type="application/json"><?= json_encode($currentDir, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.10.0/build/highlight.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.10.0/build/languages/sql.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.10.0/build/languages/php.min.js"></script>
    <script>
        (function () {
            const raw = JSON.parse(document.getElementById('raw-markdown').textContent);
            const currentDir = JSON.parse(document.getElementById('current-dir').textContent);
            const container = document.getElementById('content');

            if (typeof marked === 'undefined') {
                return;
            }

            marked.setOptions({
                gfm: true,
                breaks: true,
                headerIds: false,
                mangle: false
            });

            container.innerHTML = marked.parse(raw);

            // Syntax highlighting for HTML, CSS, JS, SQL, PHP, etc.
            if (typeof hljs !== 'undefined') {
                container.querySelectorAll('pre code').forEach(block => {
                    hljs.highlightElement(block);
                    const langClass = Array.from(block.classList).find(c => c.startsWith('language-'));
                    if (langClass && block.parentElement) {
                        const lang = langClass.replace('language-', '');
                        if (lang && lang !== 'undefined') {
                            const badge = document.createElement('span');
                            badge.className = 'code-lang-badge';
                            badge.textContent = lang;
                            block.parentElement.insertBefore(badge, block);
                        }
                    }
                });
            }

            // Rewrite relative links cleanly
            function resolvePath(baseDir, relPath) {
                const parts = (baseDir ? baseDir + '/' : '').split('/').filter(Boolean);
                const relParts = relPath.split('/');
                for (const p of relParts) {
                    if (p === '' || p === '.') continue;
                    if (p === '..') {
                        parts.pop();
                    } else {
                        parts.push(p);
                    }
                }
                return parts.join('/');
            }

            container.querySelectorAll('img[src]').forEach(img => {
                const src = img.getAttribute('src');
                if (!src || src.startsWith('http://') || src.startsWith('https://') || src.startsWith('data:')) {
                    return;
                }
                img.setAttribute('src', resolvePath(currentDir, src));
            });

            container.querySelectorAll('a[href]').forEach(a => {
                const href = a.getAttribute('href');
                if (!href || href.startsWith('http://') || href.startsWith('https://') || href.startsWith('#') || href.startsWith('mailto:')) {
                    return;
                }
                const resolved = resolvePath(currentDir, href);
                if (resolved.toLowerCase().endsWith('.md')) {
                    a.setAttribute('href', 'view.php?file=' + encodeURIComponent(resolved));
                } else {
                    a.setAttribute('href', resolved);
                    a.setAttribute('target', '_blank');
                    a.setAttribute('rel', 'noopener');
                }
            });
        })();
    </script>
</body>
</html>
