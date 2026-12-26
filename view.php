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

// Detect associated PDF & Corrigé PDF for the active exam
$pdfRel = null;
$corrigeRel = null;
if ($relFile !== '' && $currentDir !== '') {
    $baseName = pathinfo($relFile, PATHINFO_FILENAME);
    $candidatePdf = $currentDir . '/' . $baseName . '.pdf';
    if (is_file($baseDir . '/' . $candidatePdf)) {
        $pdfRel = $candidatePdf;
    }
    $candidateCorr = $currentDir . '/' . $baseName . '-corrige.pdf';
    if (is_file($baseDir . '/' . $candidateCorr)) {
        $corrigeRel = $candidateCorr;
    } elseif ($relFile === '2022/bac-theorique-2022-bd.md' && is_file($baseDir . '/2022/bac-theorique-2022-sti-corrige.pdf')) {
        $corrigeRel = '2022/bac-theorique-2022-sti-corrige.pdf';
    } elseif ($relFile === '2022/bac-theorique-2022-controle-bd.md' && is_file($baseDir . '/2022/bac-theorique-2022-controle-sti-corrige.pdf')) {
        $corrigeRel = '2022/bac-theorique-2022-controle-sti-corrige.pdf';
    }
}

// Build ordered list of all theoretical Markdown exams (2026 -> 2008)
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
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — Bac Tunisie</title>
    <link rel="stylesheet" id="hljs-theme" href="assets/vendor/github-dark.min.css">
    <style>
        :root {
            --bg-color: #0b1120;
            --surface: #131c31;
            --surface-2: #1b2744;
            --topbar-bg: rgba(19, 28, 49, 0.92);
            --border: rgba(255, 255, 255, 0.1);
            --primary: #6366f1;
            --purple: #7c3aed;
            --cyan: #22d3ee;
            --emerald: #34d399;
            --text-main: #e2e8f0;
            --text-heading: #ffffff;
            --text-h2: #a5b4fc;
            --text-h3: #67e8f9;
            --code-bg: #0f172a;
            --inline-code-bg: rgba(15, 23, 42, 0.85);
            --inline-code-color: #fde68a;
            --blockquote-bg: rgba(99, 102, 241, 0.09);
            --blockquote-color: #dbeafe;
            --link-color: #38bdf8;
            --btn-bg: rgba(255, 255, 255, 0.07);
            --btn-hover: rgba(255, 255, 255, 0.16);
            --btn-color: #ffffff;
            --table-stripe: rgba(255, 255, 255, 0.025);
        }

        [data-theme="light"] {
            --bg-color: #f1f5f9;
            --surface: #ffffff;
            --surface-2: #e2e8f0;
            --topbar-bg: rgba(255, 255, 255, 0.95);
            --border: rgba(15, 23, 42, 0.12);
            --primary: #4f46e5;
            --purple: #6d28d9;
            --cyan: #0e7490;
            --emerald: #059669;
            --text-main: #1e293b;
            --text-heading: #0f172a;
            --text-h2: #3730a3;
            --text-h3: #0e7490;
            --code-bg: #f8fafc;
            --inline-code-bg: #f1f5f9;
            --inline-code-color: #b45309;
            --blockquote-bg: #eef2ff;
            --blockquote-color: #1e293b;
            --link-color: #2563eb;
            --btn-bg: #f1f5f9;
            --btn-hover: #e2e8f0;
            --btn-color: #0f172a;
            --table-stripe: #f8fafc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.7;
            padding: 1.25rem 1rem 4rem;
            transition: background-color 0.2s, color 0.2s;
        }

        .topbar {
            max-width: 1160px;
            margin: 0 auto 1.25rem;
            padding: 0.7rem 0.95rem;
            background: var(--topbar-bg);
            border: 1px solid var(--border);
            border-radius: 0.85rem;
            backdrop-filter: blur(12px);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.55rem;
            position: sticky;
            top: 0.65rem;
            z-index: 20;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
        }

        .topbar-left, .topbar-center, .topbar-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.4rem;
        }

        .exam-select {
            font-family: inherit;
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--cyan);
            background: rgba(6, 182, 212, 0.12);
            border: 1px solid rgba(6, 182, 212, 0.35);
            border-radius: 0.5rem;
            padding: 0.38rem 0.6rem;
            cursor: pointer;
            outline: none;
        }

        .exam-select option {
            background: var(--surface);
            color: var(--text-heading);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.4rem 0.72rem;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--btn-color);
            background: var(--btn-bg);
            border: 1px solid var(--border);
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s;
        }

        .btn:hover { background: var(--btn-hover); }
        .btn-primary { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-primary:hover { filter: brightness(1.1); }
        .btn-corrige { background: var(--purple); border-color: var(--purple); color: #fff; }
        .btn-corrige:hover { filter: brightness(1.1); }
        .btn-icon { padding: 0.4rem 0.58rem; }
        .btn-disabled { opacity: 0.35; pointer-events: none; }

        .doc-container {
            max-width: 1160px;
            margin: 0 auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 1rem;
            padding: 2.1rem 2.4rem;
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.2);
        }

        .markdown-body h1, .markdown-body h2, .markdown-body h3, .markdown-body h4 {
            color: var(--text-heading);
            margin-top: 1.55em;
            margin-bottom: 0.6em;
            line-height: 1.3;
        }

        .markdown-body h1 {
            font-size: 1.95rem;
            margin-top: 0.35em;
            padding-bottom: 0.45rem;
            border-bottom: 2px solid rgba(99, 102, 241, 0.45);
        }

        .markdown-body h2 {
            font-size: 1.4rem;
            color: var(--text-h2);
            padding-bottom: 0.3rem;
            border-bottom: 1px solid var(--border);
        }

        .markdown-body h3 { font-size: 1.15rem; color: var(--text-h3); }
        .markdown-body p { margin: 0.68em 0; }
        .markdown-body a { color: var(--link-color); text-decoration: none; font-weight: 500; }
        .markdown-body a:hover { text-decoration: underline; }
        .markdown-body hr { border: none; border-top: 1px solid var(--border); margin: 1.65rem 0; }

        .markdown-body blockquote {
            margin: 0.95rem 0;
            padding: 0.8rem 1.1rem;
            background: var(--blockquote-bg);
            border-left: 4px solid var(--primary);
            border-radius: 0 0.5rem 0.5rem 0;
            color: var(--blockquote-color);
        }
        .markdown-body blockquote p { margin: 0.25rem 0; }

        .markdown-body ul, .markdown-body ol { padding-left: 1.5rem; margin: 0.6rem 0; }
        .markdown-body li { margin: 0.28rem 0; }
        .markdown-body input[type="checkbox"] { transform: scale(1.1); margin-right: 0.45rem; accent-color: var(--primary); }

        .markdown-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.05rem 0;
            font-size: 0.9rem;
            display: block;
            overflow-x: auto;
        }
        .markdown-body table th, .markdown-body table td {
            border: 1px solid var(--border);
            padding: 0.52rem 0.78rem;
            text-align: left;
            vertical-align: top;
        }
        .markdown-body table th { background: var(--surface-2); color: var(--text-heading); font-weight: 700; }
        .markdown-body table tr:nth-child(even) td { background: var(--table-stripe); }

        .markdown-body code {
            font-family: 'Cascadia Code', Consolas, 'Courier New', monospace;
            font-size: 0.86em;
            background: var(--inline-code-bg);
            color: var(--inline-code-color);
            padding: 0.14em 0.38em;
            border-radius: 0.3rem;
            border: 1px solid var(--border);
        }

        .code-wrapper {
            position: relative;
            margin: 1rem 0;
        }

        .code-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-bottom: none;
            border-radius: 0.6rem 0.6rem 0 0;
            padding: 0.32rem 0.7rem;
        }

        .code-lang-badge {
            font-family: Consolas, monospace;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-main);
            opacity: 0.85;
        }

        .copy-btn {
            font-family: inherit;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.18rem 0.55rem;
            border-radius: 0.35rem;
            background: var(--btn-bg);
            color: var(--btn-color);
            border: 1px solid var(--border);
            cursor: pointer;
        }
        .copy-btn:hover { background: var(--btn-hover); }

        .markdown-body pre {
            background: var(--code-bg);
            border: 1px solid var(--border);
            border-radius: 0 0 0.6rem 0.6rem;
            padding: 0.95rem 1.1rem;
            overflow-x: auto;
            margin: 0;
        }
        .markdown-body pre code, .markdown-body pre code.hljs {
            background: transparent;
            border: none;
            padding: 0;
            font-size: 0.84rem;
            line-height: 1.55;
        }

        .markdown-body u { text-decoration-color: var(--emerald); text-underline-offset: 3px; }
        .markdown-body img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 1rem auto;
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
            background: #ffffff;
        }

        .kbd-hint {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .fallback-pre { white-space: pre-wrap; font-family: Consolas, monospace; font-size: 0.86rem; }

        @media (max-width: 720px) {
            .doc-container { padding: 1.25rem; }
        }

        @media print {
            body { background: #fff !important; color: #000 !important; padding: 0; }
            .topbar, .kbd-hint, .copy-btn { display: none !important; }
            .doc-container { background: #fff !important; color: #000 !important; border: none; box-shadow: none; padding: 0; max-width: 100%; }
            .markdown-body h1, .markdown-body h2, .markdown-body h3, .markdown-body table th { color: #000 !important; }
            .markdown-body table th { background: #f1f5f9 !important; }
            .markdown-body table th, .markdown-body table td { border-color: #94a3b8 !important; }
            .markdown-body pre, .markdown-body code, .markdown-body .hljs { background: #f8fafc !important; color: #000 !important; border-color: #cbd5e1 !important; }
            .markdown-body blockquote { background: #f8fafc !important; color: #000 !important; border-left-color: #475569 !important; }
            .markdown-body a { color: #0f172a !important; }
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
                <a id="prevExamLink" href="view.php?file=<?= urlencode($prevExam['rel']) ?>" class="btn btn-icon" title="<?= htmlspecialchars($prevExam['label']) ?> (←)">◀</a>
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
                <a id="nextExamLink" href="view.php?file=<?= urlencode($nextExam['rel']) ?>" class="btn btn-icon" title="<?= htmlspecialchars($nextExam['label']) ?> (→)">▶</a>
            <?php else: ?>
                <span class="btn btn-icon btn-disabled">▶</span>
            <?php endif; ?>
        </div>
        <div class="topbar-right">
            <?php if ($pdfRel): ?>
                <a href="<?= htmlspecialchars($pdfRel) ?>" target="_blank" class="btn" title="Ouvrir le PDF original">📄 PDF</a>
            <?php endif; ?>
            <?php if ($relFile !== ''): ?>
                <a href="export_word.php?file=<?= urlencode($relFile) ?>" class="btn" title="Télécharger au format Word (.docx)">📝 Word</a>
            <?php endif; ?>
            <?php if ($corrigeRel): ?>
                <a href="<?= htmlspecialchars($corrigeRel) ?>" target="_blank" class="btn btn-corrige" title="Ouvrir le corrigé PDF">✅ Corrigé</a>
            <?php endif; ?>
            <button type="button" id="themeToggle" class="btn btn-icon" title="Basculer thème clair / sombre">☀️</button>
            <button type="button" class="btn btn-icon" onclick="window.print()" title="Imprimer">🖨️</button>
        </div>
    </div>

    <main class="doc-container">
        <article id="content" class="markdown-body">
            <pre class="fallback-pre"><?= htmlspecialchars($markdownContent) ?></pre>
        </article>
    </main>

    <?php if ($prevExam || $nextExam): ?>
        <p class="kbd-hint">Astuce : utilisez les touches clavier <b>←</b> et <b>→</b> pour passer d'un sujet à l'autre.</p>
    <?php endif; ?>

    <script id="raw-markdown" type="application/json"><?= json_encode($markdownContent, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script id="current-dir" type="application/json"><?= json_encode($currentDir, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script src="assets/vendor/marked.min.js"></script>
    <script src="assets/vendor/highlight.min.js"></script>
    <script src="assets/vendor/sql.min.js"></script>
    <script src="assets/vendor/php.min.js"></script>
    <script>
        (function () {
            // Theme toggle (persisted)
            const htmlEl = document.documentElement;
            const hljsTheme = document.getElementById('hljs-theme');
            const themeBtn = document.getElementById('themeToggle');
            function applyTheme(theme) {
                htmlEl.setAttribute('data-theme', theme);
                hljsTheme.href = theme === 'light' ? 'assets/vendor/github.min.css' : 'assets/vendor/github-dark.min.css';
                themeBtn.textContent = theme === 'light' ? '🌙' : '☀️';
                try { localStorage.setItem('bac-theme', theme); } catch (e) {}
            }
            let savedTheme = 'dark';
            try { savedTheme = localStorage.getItem('bac-theme') || 'dark'; } catch (e) {}
            applyTheme(savedTheme);
            themeBtn.addEventListener('click', () => {
                applyTheme(htmlEl.getAttribute('data-theme') === 'light' ? 'dark' : 'light');
            });

            // Keyboard shortcuts (← / →)
            document.addEventListener('keydown', (e) => {
                const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
                if (tag === 'input' || tag === 'textarea' || tag === 'select' || e.ctrlKey || e.altKey || e.metaKey) return;
                if (e.key === 'ArrowLeft') {
                    const prev = document.getElementById('prevExamLink');
                    if (prev) window.location.href = prev.href;
                } else if (e.key === 'ArrowRight') {
                    const next = document.getElementById('nextExamLink');
                    if (next) window.location.href = next.href;
                }
            });

            // Render Markdown
            const raw = JSON.parse(document.getElementById('raw-markdown').textContent);
            const currentDir = JSON.parse(document.getElementById('current-dir').textContent);
            const container = document.getElementById('content');
            if (typeof marked === 'undefined') return;

            marked.setOptions({ gfm: true, breaks: true, headerIds: false, mangle: false });
            container.innerHTML = marked.parse(raw);

            // Syntax highlighting + language bar + Copy button
            container.querySelectorAll('pre code').forEach(block => {
                if (typeof hljs !== 'undefined') hljs.highlightElement(block);
                const pre = block.parentElement;
                if (!pre) return;
                const langClass = Array.from(block.classList).find(c => c.startsWith('language-'));
                const lang = langClass ? langClass.replace('language-', '') : 'code';

                const wrapper = document.createElement('div');
                wrapper.className = 'code-wrapper';
                const toolbar = document.createElement('div');
                toolbar.className = 'code-toolbar';

                const badge = document.createElement('span');
                badge.className = 'code-lang-badge';
                badge.textContent = lang === 'undefined' ? 'code' : lang;

                const copyBtn = document.createElement('button');
                copyBtn.type = 'button';
                copyBtn.className = 'copy-btn';
                copyBtn.textContent = 'Copier';
                copyBtn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(block.innerText);
                        copyBtn.textContent = 'Copié !';
                        setTimeout(() => { copyBtn.textContent = 'Copier'; }, 1500);
                    } catch (e) {
                        copyBtn.textContent = 'Erreur';
                    }
                });

                toolbar.appendChild(badge);
                toolbar.appendChild(copyBtn);
                pre.parentNode.insertBefore(wrapper, pre);
                wrapper.appendChild(toolbar);
                wrapper.appendChild(pre);
            });

            // Resolve relative paths for images and links
            function resolvePath(baseDir, relPath) {
                const parts = (baseDir ? baseDir + '/' : '').split('/').filter(Boolean);
                for (const p of relPath.split('/')) {
                    if (p === '' || p === '.') continue;
                    if (p === '..') parts.pop();
                    else parts.push(p);
                }
                return parts.join('/');
            }

            container.querySelectorAll('img[src]').forEach(img => {
                const src = img.getAttribute('src');
                if (!src || src.startsWith('http://') || src.startsWith('https://') || src.startsWith('data:')) return;
                img.setAttribute('src', resolvePath(currentDir, src));
            });

            container.querySelectorAll('a[href]').forEach(a => {
                const href = a.getAttribute('href');
                if (!href || href.startsWith('http://') || href.startsWith('https://') || href.startsWith('#') || href.startsWith('mailto:')) return;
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
