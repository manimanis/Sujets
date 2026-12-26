<?php
declare(strict_types=1);

// =========================================================================
// Configuration centralisée des styles Word (unités lisibles : pt & multiplicateur)
// =========================================================================
$styleConfig = [
    // Marges de page A4 (en cm)
    'page' => [
        'margin_top' => 1.5,
        'margin_right' => 1.5,
        'margin_bottom' => 1.5,
        'margin_left' => 1.5,
    ],

    // Styles de paragraphes : normal, titre, titre1, titre2, titre3, titre4, code, quote
    // Unités : size (pt), line_spacing (1.0 / 1.15 / 1.5…), space_before/space_after (pt)
    'styles' => [
        'normal' => [
            'font' => 'Book Antiqua',
            'size' => 12,
            'bold' => false,
            'color' => '000000',
            'line_spacing' => 1.15,
            'space_before' => 6,
            'space_after' => 6,
        ],
        'titre' => [
            'font' => 'Ink Free',
            'size' => 24,
            'bold' => true,
            'color' => '000000',
            'line_spacing' => 1.15,
            'space_before' => 12,
            'space_after' => 6,
            // 'border_color' => '4F46E5',
        ],
        'titre1' => [
            'font' => 'Ink Free',
            'size' => 24,
            'bold' => true,
            'color' => '000000',
            'line_spacing' => 1.15,
            'space_before' => 12,
            'space_after' => 6,
            // 'border_color' => 'C7D2FE',
        ],
        'titre2' => [
            'font' => 'Cambria',
            'size' => 18,
            'bold' => true,
            'color' => '00000',
            'line_spacing' => 1.15,
            'space_before' => 12,
            'space_after' => 6,
        ],
        'titre3' => [
            'font' => 'Bernard Sans MT',
            'size' => 16,
            'bold' => false,
            'color' => '000000',
            'line_spacing' => 1.15,
            'space_before' => 12,
            'space_after' => 6,
        ],
        'titre4' => [
            'font' => 'Calibri',
            'size' => 10.5,
            'bold' => true,
            'color' => '334155',
            'line_spacing' => 1.15,
            'space_before' => 5,
            'space_after' => 2,
        ],
        'code' => [
            'font' => 'Consolas',
            'size' => 12,
            'bold' => false,
            'color' => '000000',
            'line_spacing' => 1.0,
            'space_before' => 3,
            'space_after' => 3,
            'bg_color' => 'F8FAFC',
            'header_bg' => '334155',
            'border_color' => '4F46E5',
        ],
        'quote' => [
            'font' => 'Calibri',
            'size' => 10,
            'bold' => false,
            'color' => '1E293B',
            'line_spacing' => 1.15,
            'space_before' => 2,
            'space_after' => 2,
            'bg_color' => 'EEF2FF',
            'border_color' => '4F46E5',
        ],
    ],

    // Cellules de tableau (padding en pt)
    'table' => [
        'font' => 'Book Antiqua',
        'size' => 12,
        'color' => '1E293B',
        'header_bg' => 'E2E8F0',
        'header_color' => '0F172A',
        'stripe_bg' => 'F8FAFC',
        'border_color' => '64748B',
        'inside_border' => '94A3B8',
        'padding_top' => 2.8,
        'padding_bottom' => 2.8,
        'padding_left' => 2.8,
        'padding_right' => 2.8,
    ],

    // Puces et numéros (indent_left, hanging, space_before/after en pt)
    'lists' => [
        'bullet_char' => '•',
        'color' => '4F46E5',
        'bold' => true,
        'indent_left' => 0,
        'hanging' => 18,
        'space_before' => 6,
        'space_after' => 6,
    ],

    // Palette de coloration syntaxique (compatible impression claire)
    'syntax' => [
        'default' => '0F172A',
        'comment' => '64748B',
        'string' => '047857',
        'number' => 'B45309',
        'keyword' => '7C3AED',
        'sql_kw' => '1D4ED8',
        'variable' => '0E7490',
        'tag' => '1D4ED8',
        'attr' => '0E7490',
        'php_tag' => 'BE123C',
        'func' => '6D28D9',
        'prop' => '0E7490',
    ],
];

// Helpers de conversion d'unités OpenXML
function ptToTwips(float $pt): int
{
    return (int) round($pt * 20);
}
function ptToHalfPt(float $pt): int
{
    return (int) round($pt * 2);
}
function cmToTwips(float $cm): int
{
    return (int) round($cm * 566.929);
}
function lineMultToTwips(float $mult): int
{
    return (int) round($mult * 240);
}

$requested = isset($_GET['file']) ? (string) $_GET['file'] : '';
$requested = str_replace('\\', '/', $requested);

$baseDir = realpath(__DIR__);
$targetPath = ($requested !== '') ? realpath($baseDir . '/' . $requested) : false;

$isValid = (
    $targetPath !== false &&
    is_file($targetPath) &&
    strtolower(pathinfo($targetPath, PATHINFO_EXTENSION)) === 'md' &&
    str_starts_with(str_replace('\\', '/', $targetPath), str_replace('\\', '/', $baseDir) . '/')
);

if (!$isValid) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Fichier Markdown introuvable ou invalide.';
    exit;
}

if (!class_exists('ZipArchive')) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Extension PHP ZipArchive non disponible.';
    exit;
}

$markdown = (string) file_get_contents($targetPath);
$markdown = (string) preg_replace('/(?s)^<!-- NAV_BAR -->.*?<!-- \/NAV_BAR -->\s*/', '', $markdown);
$baseName = pathinfo($targetPath, PATHINFO_FILENAME);

function xmlEsc(string $text): string
{
    return htmlspecialchars($text, ENT_XML1 | ENT_COMPAT, 'UTF-8');
}

function makeCodeRun(string $text, string $color, ?bool $bold = null, bool $italic = false): string
{
    global $styleConfig;
    if ($text === '')
        return '';
    $cs = $styleConfig['styles']['code'];
    $f = xmlEsc($cs['font']);
    $sz = ptToHalfPt((float) $cs['size']);
    $isBold = $bold ?? (bool) $cs['bold'];
    $rPr = '<w:rPr>'
        . '<w:rFonts w:ascii="' . $f . '" w:hAnsi="' . $f . '" w:cs="' . $f . '"/>'
        . '<w:sz w:val="' . $sz . '"/><w:szCs w:val="' . $sz . '"/>'
        . '<w:color w:val="' . $color . '"/>'
        . ($isBold ? '<w:b/>' : '')
        . ($italic ? '<w:i/>' : '')
        . '</w:rPr>';
    return '<w:r>' . $rPr . '<w:t xml:space="preserve">' . xmlEsc($text) . '</w:t></w:r>';
}

function makeMarkerRun(string $marker): string
{
    global $styleConfig;
    $ls = $styleConfig['lists'];
    $ns = $styleConfig['styles']['normal'];
    $f = xmlEsc($ns['font']);
    $sz = ptToHalfPt((float) $ns['size']);
    $rPr = '<w:rPr>'
        . '<w:rFonts w:ascii="' . $f . '" w:hAnsi="' . $f . '" w:cs="' . $f . '"/>'
        . '<w:sz w:val="' . $sz . '"/><w:szCs w:val="' . $sz . '"/>'
        . '<w:color w:val="' . xmlEsc($ls['color']) . '"/>'
        . ($ls['bold'] ? '<w:b/>' : '')
        . '</w:rPr>';
    return '<w:r>' . $rPr . '<w:t xml:space="preserve">' . xmlEsc($marker) . '</w:t></w:r>';
}

/**
 * Pure-PHP syntax highlighter returning OpenXML <w:r> runs for HTML, CSS, JS, SQL and PHP.
 */
function highlightCodeLine(string $line, string $lang): string
{
    global $styleConfig;
    $pal = $styleConfig['syntax'];
    $lang = strtolower(trim($lang));

    if ($line === '')
        return makeCodeRun(' ', $pal['default']);

    $prefix = '';
    if (preg_match('/^(\s*\d+\s{1,3})(.*)$/', $line, $m)) {
        $prefix = makeCodeRun($m[1], '94A3B8', false);
        $line = $m[2];
    }

    if ($lang === 'js')
        $lang = 'javascript';
    if ($lang === 'htm' || $lang === 'xml')
        $lang = 'html';

    $out = $prefix;
    if ($lang === 'html') {
        $pat = '/(<!--.*?-->|<!DOCTYPE[^>]*>|<\/?[a-zA-Z0-9_-]+|\/?>|"[^"]*"|\'[^\']*\'|\b[a-zA-Z_:][a-zA-Z0-9_.:-]*(?=\s*=))/i';
        $parts = preg_split($pat, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$line];
        foreach ($parts as $p) {
            if (str_starts_with($p, '<!--'))
                $out .= makeCodeRun($p, $pal['comment'], false, true);
            elseif (stripos($p, '<!DOCTYPE') === 0)
                $out .= makeCodeRun($p, $pal['keyword'], true);
            elseif (preg_match('/^<\/?[a-zA-Z0-9_-]+$/', $p) || $p === '>' || $p === '/>')
                $out .= makeCodeRun($p, $pal['tag'], true);
            elseif (str_starts_with($p, '"') || str_starts_with($p, "'"))
                $out .= makeCodeRun($p, $pal['string']);
            elseif (preg_match('/^[a-zA-Z_:][a-zA-Z0-9_.:-]*$/', $p))
                $out .= makeCodeRun($p, $pal['attr']);
            else
                $out .= makeCodeRun($p, $pal['default']);
        }
        return $out;
    }

    if ($lang === 'css') {
        $pat = '/(\/\*.*?\*\/|#[0-9a-fA-F]{3,8}\b|"[^"]*"|\'[^\']*\'|\b\d+(?:\.\d+)?(?:px|em|rem|%|vh|vw|s|ms)?\b|[a-z-]+(?=\s*:)|[.#][a-zA-Z_-][a-zA-Z0-9_-]*)/i';
        $parts = preg_split($pat, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$line];
        foreach ($parts as $p) {
            if (str_starts_with($p, '/*'))
                $out .= makeCodeRun($p, $pal['comment'], false, true);
            elseif (preg_match('/^#[0-9a-fA-F]{3,8}$/', $p))
                $out .= makeCodeRun($p, $pal['number'], true);
            elseif (str_starts_with($p, '"') || str_starts_with($p, "'"))
                $out .= makeCodeRun($p, $pal['string']);
            elseif (preg_match('/^\d/', $p))
                $out .= makeCodeRun($p, $pal['number']);
            elseif (str_starts_with($p, '.') || str_starts_with($p, '#'))
                $out .= makeCodeRun($p, $pal['tag'], true);
            elseif (preg_match('/^[a-z-]+$/i', $p) && str_contains($line, $p . ':'))
                $out .= makeCodeRun($p, $pal['prop']);
            else
                $out .= makeCodeRun($p, $pal['default']);
        }
        return $out;
    }

    if ($lang === 'sql') {
        $sqlKw = 'SELECT|FROM|WHERE|INSERT|INTO|VALUES|UPDATE|SET|DELETE|CREATE|ALTER|DROP|TABLE|DATABASE|ADD|MODIFY|CONSTRAINT|PRIMARY|KEY|FOREIGN|REFERENCES|CHECK|UNIQUE|NOT|NULL|DEFAULT|ON|CASCADE|AND|OR|IN|BETWEEN|LIKE|IS|AS|DISTINCT|ORDER|BY|ASC|DESC|GROUP|HAVING|JOIN|INNER|LEFT|RIGHT|UNION|GRANT|REVOKE|TO|WITH|OPTION|ALL|PUBLIC|USER|IDENTIFIED|VARCHAR|CHAR|INT|INTEGER|DATE|DATETIME|FLOAT|DECIMAL|BOOLEAN|TRUE|FALSE';
        $sqlFn = 'COUNT|SUM|AVG|MIN|MAX|UPPER|LOWER|LENGTH|SUBSTR|CONCAT|YEAR|MONTH|DAY|NOW|CURDATE|DATEDIFF|ROUND';
        $pat = '/(--.*$|\/\*.*?\*\/|\'[^\']*\'|"[^"]*"|\b(?:' . $sqlKw . ')\b|\b(?:' . $sqlFn . ')\b|\b\d+(?:\.\d+)?\b)/i';
        $parts = preg_split($pat, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$line];
        foreach ($parts as $p) {
            if (str_starts_with($p, '--') || str_starts_with($p, '/*'))
                $out .= makeCodeRun($p, $pal['comment'], false, true);
            elseif (str_starts_with($p, "'") || str_starts_with($p, '"'))
                $out .= makeCodeRun($p, $pal['string']);
            elseif (preg_match('/^(?:' . $sqlKw . ')$/i', $p))
                $out .= makeCodeRun($p, $pal['sql_kw'], true);
            elseif (preg_match('/^(?:' . $sqlFn . ')$/i', $p))
                $out .= makeCodeRun($p, $pal['func']);
            elseif (preg_match('/^\d/', $p))
                $out .= makeCodeRun($p, $pal['number']);
            else
                $out .= makeCodeRun($p, $pal['default']);
        }
        return $out;
    }

    if ($lang === 'php') {
        $phpKw = 'if|else|elseif|while|do|for|foreach|as|switch|case|break|continue|return|function|echo|print|die|exit|require|require_once|include|include_once|isset|empty|or|and|true|false|null|new|class|public|private|protected|array|try|catch';
        $pat = '/(<\?php|<\?=|\?>|\/\/.*$|\/\*.*?\*\/|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|\$[a-zA-Z_][a-zA-Z0-9_]*|\b(?:' . $phpKw . ')\b|\b[a-zA-Z_][a-zA-Z0-9_]*(?=\s*\()|\b\d+(?:\.\d+)?\b)/i';
        $parts = preg_split($pat, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$line];
        foreach ($parts as $p) {
            if (preg_match('/^(<\?php|<\?=|\?>)$/i', $p))
                $out .= makeCodeRun($p, $pal['php_tag'], true);
            elseif (str_starts_with($p, '//') || str_starts_with($p, '/*'))
                $out .= makeCodeRun($p, $pal['comment'], false, true);
            elseif (str_starts_with($p, '"') || str_starts_with($p, "'"))
                $out .= makeCodeRun($p, $pal['string']);
            elseif (str_starts_with($p, '$'))
                $out .= makeCodeRun($p, $pal['variable']);
            elseif (preg_match('/^(?:' . $phpKw . ')$/i', $p))
                $out .= makeCodeRun($p, $pal['keyword'], true);
            elseif (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $p))
                $out .= makeCodeRun($p, $pal['func']);
            elseif (preg_match('/^\d/', $p))
                $out .= makeCodeRun($p, $pal['number']);
            else
                $out .= makeCodeRun($p, $pal['default']);
        }
        return $out;
    }

    if ($lang === 'javascript') {
        $jsKw = 'function|let|const|var|if|else|for|while|do|return|true|false|null|undefined|new|switch|case|break|continue|class|try|catch|this';
        $pat = '/(\/\/.*$|\/\*.*?\*\/|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|`[^`]*`|\b(?:' . $jsKw . ')\b|\b[a-zA-Z_][a-zA-Z0-9_]*(?=\s*\()|\b\d+(?:\.\d+)?\b)/';
        $parts = preg_split($pat, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$line];
        foreach ($parts as $p) {
            if (str_starts_with($p, '//') || str_starts_with($p, '/*'))
                $out .= makeCodeRun($p, $pal['comment'], false, true);
            elseif (str_starts_with($p, '"') || str_starts_with($p, "'") || str_starts_with($p, '`'))
                $out .= makeCodeRun($p, $pal['string']);
            elseif (preg_match('/^(?:' . $jsKw . ')$/', $p))
                $out .= makeCodeRun($p, $pal['keyword'], true);
            elseif (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $p))
                $out .= makeCodeRun($p, $pal['func']);
            elseif (preg_match('/^\d/', $p))
                $out .= makeCodeRun($p, $pal['number']);
            else
                $out .= makeCodeRun($p, $pal['default']);
        }
        return $out;
    }

    return $out . makeCodeRun($line, $pal['default']);
}

function buildRuns(string $text, string $styleKey = 'normal', ?bool $forceBold = null, ?string $colorOverride = null, ?float $sizeOverridePt = null): string
{
    global $styleConfig;
    $st = $styleConfig['styles'][$styleKey] ?? $styleConfig['styles']['normal'];
    $fontBody = xmlEsc($st['font']);
    $fontCode = xmlEsc($styleConfig['styles']['code']['font']);
    $sizeHalfPt = ptToHalfPt($sizeOverridePt ?? (float) $st['size']);
    $color = $colorOverride ?? $st['color'];
    $baseBold = $forceBold ?? (bool) $st['bold'];

    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = (string) preg_replace('/!\[([^\]]*)\]\([^)]+\)/', '[Illustration : $1]', $text);
    $text = (string) preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);
    $text = (string) preg_replace('/<\/?(?:strong|b)>/i', '**', $text);
    $text = (string) preg_replace('/<\/?(?:em|i)>/i', '*', $text);

    $pattern = '/(<br\s*\/?>|`[^`]+`|<u>.*?<\/u>|<sup>.*?<\/sup>|\*\*\*[^*]+\*\*\*|\*\*[^*]+\*\*|\*[^*\n]+\*)/is';
    $tokens = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) ?: [$text];

    $xml = '';
    foreach ($tokens as $tok) {
        if (preg_match('/^<br\s*\/?>$/i', $tok)) {
            $xml .= '<w:r><w:br/></w:r>';
            continue;
        }

        $bold = $baseBold;
        $italic = false;
        $underline = false;
        $sup = false;
        $code = false;
        $inner = $tok;

        if (preg_match('/^`([^`]+)`$/s', $tok, $m)) {
            $code = true;
            $inner = $m[1];
        } elseif (preg_match('/^<u>(.*?)<\/u>$/is', $tok, $m)) {
            $underline = true;
            $inner = $m[1];
            if (preg_match('/^\*\*(.+)\*\*$/s', $inner, $bm)) {
                $bold = true;
                $inner = $bm[1];
            }
        } elseif (preg_match('/^<sup>(.*?)<\/sup>$/is', $tok, $m)) {
            $sup = true;
            $inner = $m[1];
        } elseif (preg_match('/^\*\*\*(.+)\*\*\*$/s', $tok, $m)) {
            $bold = true;
            $italic = true;
            $inner = $m[1];
        } elseif (preg_match('/^\*\*(.+)\*\*$/s', $tok, $m)) {
            $bold = true;
            $inner = $m[1];
        } elseif (preg_match('/^\*([^*\n]+)\*$/s', $tok, $m)) {
            $italic = true;
            $inner = $m[1];
        }

        $inner = strip_tags($inner);
        if ($inner === '')
            continue;

        $rPr = '<w:rPr>';
        if ($code) {
            $cSz = ptToHalfPt(max(7.5, (float) $styleConfig['styles']['code']['size'] + 0.5));
            $rPr .= '<w:rFonts w:ascii="' . $fontCode . '" w:hAnsi="' . $fontCode . '" w:cs="' . $fontCode . '"/>'
                . '<w:sz w:val="' . $cSz . '"/><w:szCs w:val="' . $cSz . '"/>'
                . '<w:color w:val="9A3412"/>'
                . '<w:shd w:val="clear" w:color="auto" w:fill="F1F5F9"/>';
        } else {
            $rPr .= '<w:rFonts w:ascii="' . $fontBody . '" w:hAnsi="' . $fontBody . '" w:cs="' . $fontBody . '"/>'
                . '<w:sz w:val="' . $sizeHalfPt . '"/><w:szCs w:val="' . $sizeHalfPt . '"/>'
                . '<w:color w:val="' . xmlEsc($color) . '"/>';
        }
        if ($bold)
            $rPr .= '<w:b/>';
        if ($italic)
            $rPr .= '<w:i/>';
        if ($underline)
            $rPr .= '<w:u w:val="single"/>';
        if ($sup)
            $rPr .= '<w:vertAlign w:val="superscript"/>';
        $rPr .= '</w:rPr>';

        $xml .= '<w:r>' . $rPr . '<w:t xml:space="preserve">' . xmlEsc($inner) . '</w:t></w:r>';
    }

    return $xml;
}

function makeParagraph(string $runs, string $styleId = 'Normal', string $extraPPr = ''): string
{
    return '<w:p><w:pPr><w:pStyle w:val="' . $styleId . '"/>' . $extraPPr . '</w:pPr>' . $runs . '</w:p>';
}

function parseTableRow(string $line): array
{
    return array_map('trim', explode('|', trim(trim($line), '|')));
}

function isTableSeparator(string $line): bool
{
    return (bool) preg_match('/^\s*\|?(\s*:?-{2,}:?\s*\|)+\s*:?-{2,}:?\s*\|?\s*$/', $line);
}

$lines = preg_split('/\r?\n/', $markdown) ?: [];
$bodyXml = '';
$i = 0;
$n = count($lines);
$ls = $styleConfig['lists'];
$listPPr = '<w:ind w:left="' . ptToTwips((float) $ls['indent_left']) . '" w:hanging="' . ptToTwips((float) $ls['hanging']) . '"/>'
    . '<w:spacing w:before="' . ptToTwips((float) $ls['space_before']) . '" w:after="' . ptToTwips((float) $ls['space_after']) . '"/>';

while ($i < $n) {
    $line = $lines[$i];
    $trimmed = trim($line);

    if ($trimmed === '') {
        $i++;
        continue;
    }

    // Fenced code block
    if (preg_match('/^```([a-zA-Z0-9_-]*)\s*$/', $trimmed, $m)) {
        $lang = strtolower($m[1] !== '' ? $m[1] : 'code');
        $langLabel = strtoupper($lang);
        $codeLines = [];
        $i++;
        while ($i < $n && !preg_match('/^```\s*$/', trim($lines[$i]))) {
            $codeLines[] = $lines[$i];
            $i++;
        }
        $i++;

        $cs = $styleConfig['styles']['code'];
        $cf = xmlEsc($cs['font']);
        $bodyXml .= makeParagraph(
            '<w:r><w:rPr><w:rFonts w:ascii="' . $cf . '" w:hAnsi="' . $cf . '"/><w:b/><w:sz w:val="15"/><w:color w:val="FFFFFF"/></w:rPr><w:t>' . xmlEsc($langLabel) . '</w:t></w:r>',
            'CodeBlock',
            '<w:shd w:val="clear" w:color="auto" w:fill="' . xmlEsc($cs['header_bg']) . '"/><w:spacing w:before="100" w:after="0"/><w:keepNext/>'
        );

        foreach ($codeLines as $idx => $cl) {
            $isLast = ($idx === count($codeLines) - 1);
            $after = $isLast ? '100' : (string) ptToTwips((float) $cs['space_after']);
            $borderBottom = $isLast ? '<w:bottom w:val="single" w:sz="4" w:space="3" w:color="CBD5E1"/>' : '';
            $extra = '<w:pBdr><w:left w:val="single" w:sz="8" w:space="6" w:color="' . xmlEsc($cs['border_color']) . '"/><w:right w:val="single" w:sz="4" w:space="4" w:color="CBD5E1"/>' . $borderBottom . '</w:pBdr>'
                . '<w:spacing w:before="' . ptToTwips((float) $cs['space_before']) . '" w:after="' . $after . '" w:line="' . lineMultToTwips((float) $cs['line_spacing']) . '" w:lineRule="auto"/>';
            $bodyXml .= makeParagraph(highlightCodeLine($cl, $lang), 'CodeBlock', $extra);
        }
        continue;
    }

    // Horizontal rule
    if (preg_match('/^[-*_]{3,}\s*$/', $trimmed)) {
        $bodyXml .= makeParagraph('', 'Normal', '<w:pBdr><w:bottom w:val="single" w:sz="6" w:space="1" w:color="CBD5E1"/></w:pBdr><w:spacing w:before="80" w:after="80"/>');
        $i++;
        continue;
    }

    // Headings: # -> Title (titre), ## -> Heading1 (titre1), ### -> Heading2 (titre2), #### -> Heading3 (titre3), ##### -> Heading4 (titre4)
    if (preg_match('/^(#{1,5})\s+(.+)$/', $trimmed, $m)) {
        $level = strlen($m[1]);
        $map = [
            1 => ['key' => 'titre', 'id' => 'Title'],
            2 => ['key' => 'titre1', 'id' => 'Heading1'],
            3 => ['key' => 'titre2', 'id' => 'Heading2'],
            4 => ['key' => 'titre3', 'id' => 'Heading3'],
            5 => ['key' => 'titre4', 'id' => 'Heading4'],
        ];
        $target = $map[$level];
        $bodyXml .= makeParagraph(buildRuns($m[2], $target['key']), $target['id']);
        $i++;
        continue;
    }

    // Markdown table
    if (str_contains($trimmed, '|') && ($i + 1) < $n && isTableSeparator($lines[$i + 1])) {
        $headerCells = parseTableRow($trimmed);
        $i += 2;
        $dataRows = [];
        while ($i < $n && str_contains($lines[$i], '|') && trim($lines[$i]) !== '') {
            $dataRows[] = parseTableRow($lines[$i]);
            $i++;
        }

        $tb = $styleConfig['table'];
        $colCount = max(1, count($headerCells));
        $colWidth = (int) floor(9600 / $colCount);

        $tbl = '<w:tbl><w:tblPr><w:tblW w:w="9600" w:type="dxa"/>'
            . '<w:tblBorders>'
            . '<w:top w:val="single" w:sz="6" w:space="0" w:color="' . xmlEsc($tb['border_color']) . '"/>'
            . '<w:left w:val="single" w:sz="6" w:space="0" w:color="' . xmlEsc($tb['border_color']) . '"/>'
            . '<w:bottom w:val="single" w:sz="6" w:space="0" w:color="' . xmlEsc($tb['border_color']) . '"/>'
            . '<w:right w:val="single" w:sz="6" w:space="0" w:color="' . xmlEsc($tb['border_color']) . '"/>'
            . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="' . xmlEsc($tb['inside_border']) . '"/>'
            . '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="' . xmlEsc($tb['inside_border']) . '"/>'
            . '</w:tblBorders>'
            . '<w:tblCellMar>'
            . '<w:top w:w="' . ptToTwips((float) $tb['padding_top']) . '" w:type="dxa"/>'
            . '<w:left w:w="' . ptToTwips((float) $tb['padding_left']) . '" w:type="dxa"/>'
            . '<w:bottom w:w="' . ptToTwips((float) $tb['padding_bottom']) . '" w:type="dxa"/>'
            . '<w:right w:w="' . ptToTwips((float) $tb['padding_right']) . '" w:type="dxa"/>'
            . '</w:tblCellMar>'
            . '</w:tblPr><w:tblGrid>';
        for ($c = 0; $c < $colCount; $c++)
            $tbl .= '<w:gridCol w:w="' . $colWidth . '"/>';
        $tbl .= '</w:tblGrid><w:tr><w:trPr><w:tblHeader/></w:trPr>';
        for ($c = 0; $c < $colCount; $c++) {
            $tbl .= '<w:tc><w:tcPr><w:tcW w:w="' . $colWidth . '" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="' . xmlEsc($tb['header_bg']) . '"/></w:tcPr>'
                . makeParagraph(buildRuns($headerCells[$c] ?? '', 'normal', true, $tb['header_color'], (float) $tb['size']), 'Normal', '<w:spacing w:before="0" w:after="0"/>')
                . '</w:tc>';
        }
        $tbl .= '</w:tr>';

        foreach ($dataRows as $rIdx => $row) {
            $fill = ($rIdx % 2 === 1) ? $tb['stripe_bg'] : 'FFFFFF';
            $tbl .= '<w:tr>';
            for ($c = 0; $c < $colCount; $c++) {
                $tbl .= '<w:tc><w:tcPr><w:tcW w:w="' . $colWidth . '" w:type="dxa"/><w:shd w:val="clear" w:color="auto" w:fill="' . xmlEsc($fill) . '"/></w:tcPr>'
                    . makeParagraph(buildRuns($row[$c] ?? '', 'normal', false, $tb['color'], (float) $tb['size']), 'Normal', '<w:spacing w:before="0" w:after="0"/>')
                    . '</w:tc>';
            }
            $tbl .= '</w:tr>';
        }
        $tbl .= '</w:tbl>';
        $bodyXml .= $tbl . makeParagraph('', 'Normal', '<w:spacing w:before="0" w:after="60"/>');
        continue;
    }

    // Blockquote
    if (preg_match('/^>\s?(.*)$/', $trimmed, $m)) {
        $bodyXml .= makeParagraph(buildRuns($m[1], 'quote'), 'Quote');
        $i++;
        continue;
    }

    // Checkbox list item
    if (preg_match('/^[-*]\s+\[([ xX])\]\s*(.*)$/', $trimmed, $m)) {
        $box = (strtolower($m[1]) === 'x') ? '☑ ' : '☐ ';
        $bodyXml .= makeParagraph(makeMarkerRun($box) . buildRuns($m[2], 'normal'), 'Normal', $listPPr);
        $i++;
        continue;
    }

    // Unordered bullet list item
    if (preg_match('/^[-*]\s+(.+)$/', $trimmed, $m)) {
        $bodyXml .= makeParagraph(makeMarkerRun($ls['bullet_char'] . ' ') . buildRuns($m[1], 'normal'), 'Normal', $listPPr);
        $i++;
        continue;
    }

    // Ordered numbered list item (1. / 2. / 1) / 2))
    if (preg_match('/^(\d+[.)])\s+(.+)$/', $trimmed, $m)) {
        $bodyXml .= makeParagraph(makeMarkerRun($m[1] . ' ') . buildRuns($m[2], 'normal'), 'Normal', $listPPr);
        $i++;
        continue;
    }

    // Regular paragraph
    $bodyXml .= makeParagraph(buildRuns($trimmed, 'normal'), 'Normal');
    $i++;
}

// Helper to emit a complete Word paragraph style definition from $styleConfig['styles'][$key]
function buildStyleXml(string $styleId, string $name, string $key, bool $isDefault = false, ?int $outlineLvl = null, string $extraPPr = ''): string
{
    global $styleConfig;
    $st = $styleConfig['styles'][$key];
    $f = xmlEsc($st['font']);
    $sz = ptToHalfPt((float) $st['size']);
    $sb = ptToTwips((float) $st['space_before']);
    $sa = ptToTwips((float) $st['space_after']);
    $ln = lineMultToTwips((float) $st['line_spacing']);

    $pPr = '<w:spacing w:before="' . $sb . '" w:after="' . $sa . '" w:line="' . $ln . '" w:lineRule="auto"/>';
    if ($outlineLvl !== null) {
        $pPr .= '<w:keepNext/><w:outlineLvl w:val="' . $outlineLvl . '"/>';
    }
    if (!empty($st['border_color']) && in_array($key, ['titre', 'titre1'], true)) {
        $bSz = ($key === 'titre') ? '12' : '6';
        $pPr .= '<w:pBdr><w:bottom w:val="single" w:sz="' . $bSz . '" w:space="3" w:color="' . xmlEsc($st['border_color']) . '"/></w:pBdr>';
    }
    $pPr .= $extraPPr;

    $rPr = '<w:rFonts w:ascii="' . $f . '" w:hAnsi="' . $f . '" w:cs="' . $f . '"/>'
        . '<w:sz w:val="' . $sz . '"/><w:szCs w:val="' . $sz . '"/>'
        . '<w:color w:val="' . xmlEsc($st['color']) . '"/>'
        . ($st['bold'] ? '<w:b/>' : '');

    return '<w:style w:type="paragraph"' . ($isDefault ? ' w:default="1"' : '') . ' w:styleId="' . $styleId . '">'
        . '<w:name w:val="' . $name . '"/>'
        . ($isDefault ? '' : '<w:basedOn w:val="Normal"/>')
        . ($outlineLvl !== null ? '<w:next w:val="Normal"/>' : '')
        . '<w:qFormat/>'
        . '<w:pPr>' . $pPr . '</w:pPr>'
        . '<w:rPr>' . $rPr . '</w:rPr>'
        . '</w:style>';
}

$nSt = $styleConfig['styles']['normal'];
$qSt = $styleConfig['styles']['quote'];
$cSt = $styleConfig['styles']['code'];

$stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
    . '<w:docDefaults><w:rPrDefault><w:rPr>'
    . '<w:rFonts w:ascii="' . xmlEsc($nSt['font']) . '" w:hAnsi="' . xmlEsc($nSt['font']) . '" w:cs="' . xmlEsc($nSt['font']) . '"/>'
    . '<w:sz w:val="' . ptToHalfPt((float) $nSt['size']) . '"/><w:szCs w:val="' . ptToHalfPt((float) $nSt['size']) . '"/>'
    . '<w:color w:val="' . xmlEsc($nSt['color']) . '"/>'
    . '</w:rPr></w:rPrDefault>'
    . '<w:pPrDefault><w:pPr><w:spacing w:after="' . ptToTwips((float) $nSt['space_after']) . '" w:line="' . lineMultToTwips((float) $nSt['line_spacing']) . '" w:lineRule="auto"/></w:pPr></w:pPrDefault>'
    . '</w:docDefaults>'
    . buildStyleXml('Normal', 'Normal', 'normal', true)
    . buildStyleXml('Title', 'Title', 'titre', false, 0)
    . buildStyleXml('Heading1', 'heading 1', 'titre1', false, 0)
    . buildStyleXml('Heading2', 'heading 2', 'titre2', false, 1)
    . buildStyleXml('Heading3', 'heading 3', 'titre3', false, 2)
    . buildStyleXml('Heading4', 'heading 4', 'titre4', false, 3)
    . buildStyleXml(
        'Quote',
        'Quote',
        'quote',
        false,
        null,
        '<w:shd w:val="clear" w:color="auto" w:fill="' . xmlEsc($qSt['bg_color']) . '"/>'
        . '<w:pBdr><w:left w:val="single" w:sz="18" w:space="8" w:color="' . xmlEsc($qSt['border_color']) . '"/></w:pBdr>'
        . '<w:ind w:left="240" w:right="160"/>'
    )
    . buildStyleXml(
        'CodeBlock',
        'Code Block',
        'code',
        false,
        null,
        '<w:shd w:val="clear" w:color="auto" w:fill="' . xmlEsc($cSt['bg_color']) . '"/>'
        . '<w:ind w:left="120" w:right="120"/>'
    )
    . '</w:styles>';

$pg = $styleConfig['page'];
$documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
    . '<w:body>' . $bodyXml
    . '<w:sectPr><w:pgSz w:w="11906" w:h="16838"/>'
    . '<w:pgMar w:top="' . cmToTwips((float) $pg['margin_top']) . '" w:right="' . cmToTwips((float) $pg['margin_right']) . '" w:bottom="' . cmToTwips((float) $pg['margin_bottom']) . '" w:left="' . cmToTwips((float) $pg['margin_left']) . '" w:header="500" w:footer="500" w:gutter="0"/>'
    . '</w:sectPr></w:body></w:document>';

$contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
    . '<Default Extension="xml" ContentType="application/xml"/>'
    . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
    . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
    . '</Types>';

$relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
    . '</Relationships>';

$docRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
    . '</Relationships>';

$tmpFile = tempnam(sys_get_temp_dir(), 'bac_docx_');
if ($tmpFile === false) {
    http_response_code(500);
    echo 'Impossible de créer un fichier temporaire.';
    exit;
}

$zip = new ZipArchive();
if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
    @unlink($tmpFile);
    http_response_code(500);
    echo 'Impossible de créer l’archive DOCX.';
    exit;
}

$zip->addFromString('[Content_Types].xml', $contentTypesXml);
$zip->addFromString('_rels/.rels', $relsXml);
$zip->addFromString('word/_rels/document.xml.rels', $docRelsXml);
$zip->addFromString('word/styles.xml', $stylesXml);
$zip->addFromString('word/document.xml', $documentXml);
$zip->close();

$downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', $baseName) . '.docx';

header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Length: ' . filesize($tmpFile));
header('Cache-Control: no-store, no-cache, must-revalidate');

readfile($tmpFile);
@unlink($tmpFile);
exit;
