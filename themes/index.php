<?php
function detectBootstrapVersion(string $directory): ?string
{
    $bootstrapFiles = [
        $directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'bootstrap' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'bootstrap.min.css',
        $directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'bootstrap' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'bootstrap.css',
        $directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'bootstrap.min.css'
    ];

    foreach ($bootstrapFiles as $file) {
        if (!is_file($file)) {
            continue;
        }

        $handle = fopen($file, 'rb');
        if ($handle === false) {
            continue;
        }

        $snippet = (string) fread($handle, 2048);
        fclose($handle);

        if (preg_match('/Bootstrap\s+v?(\d+\.\d+\.\d+)/i', $snippet, $matches) === 1) {
            return $matches[1];
        }
    }

    return null;
}

$themeDirectories = array_filter(glob(__DIR__ . '/*'), 'is_dir');
$themes = [];

foreach ($themeDirectories as $directory) {
    $folderName = basename($directory);
    $entryFile = null;
    $stack = [];
    $bootstrapVersion = null;

    foreach (['index.html', 'index.php'] as $candidate) {
        if (is_file($directory . DIRECTORY_SEPARATOR . $candidate)) {
            $entryFile = $candidate;
            break;
        }
    }

    if ($entryFile === null) {
        continue;
    }

    $entryExtension = strtolower((string) pathinfo($entryFile, PATHINFO_EXTENSION));
    if ($entryExtension === 'html') {
        $stack[] = 'HTML';
    } elseif ($entryExtension === 'php') {
        $stack[] = 'PHP';
    }

    if (is_dir($directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css')) {
        $stack[] = 'CSS';
    }

    if (is_dir($directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js')) {
        $stack[] = 'JavaScript';
    }

    if (
        is_dir($directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'bootstrap') ||
        is_file($directory . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'bootstrap.min.css')
    ) {
        $bootstrapVersion = detectBootstrapVersion($directory);
        $stack[] = $bootstrapVersion !== null ? 'Bootstrap ' . $bootstrapVersion : 'Bootstrap';
    }

    $stack = array_values(array_unique($stack));

    $previewImage = null;
    $previewCandidates = [
        'preview.webp',
        'preview.png',
        'preview.jpg',
        'screenshot.webp',
        'screenshot.png',
        'screenshot.jpg',
        'assets/img/logo.webp',
        'assets/img/logo.png',
        'assets/img/logo.jpg'
    ];

    foreach ($previewCandidates as $candidate) {
        if (is_file($directory . DIRECTORY_SEPARATOR . $candidate)) {
            $previewImage = $folderName . '/' . str_replace(DIRECTORY_SEPARATOR, '/', $candidate);
            break;
        }
    }

    $displayName = preg_replace('/[-_]+/', ' ', $folderName);
    $displayName = preg_replace('/\s+/', ' ', (string) $displayName);
    $displayName = trim((string) $displayName);

    $themes[] = [
        'name' => ucwords($displayName),
        'folder' => $folderName,
        'href' => $folderName . '/' . $entryFile,
        'preview' => $previewImage,
        'stack' => $stack
    ];
}

usort(
    $themes,
    static function (array $left, array $right): int {
        return strcmp($left['name'], $right['name']);
    }
);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Theme Previews | Parimala Hospital</title>
    <style>
        :root {
            --ink: #102326;
            --muted: #5d6a6c;
            --line: #dce7e5;
            --soft: #f2f8f7;
            --teal: #0f766e;
            --teal-dark: #0a5c57;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--soft);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page-shell {
            margin: 0 auto;
            max-width: 1240px;
            padding: 48px 24px 72px;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .eyebrow {
            color: #b97a12;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.08rem;
            margin: 0 0 10px;
            text-transform: uppercase;
        }

        h1 {
            font-size: clamp(2.2rem, 5vw, 3.8rem);
            line-height: 1;
            margin: 0 0 14px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 1.05rem;
            margin: 0;
            max-width: 760px;
        }

        .theme-grid {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        .theme-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: 0 18px 60px rgba(16, 35, 38, 0.08);
            display: block;
            overflow: hidden;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .theme-card:hover,
        .theme-card:focus-visible {
            border-color: rgba(15, 118, 110, 0.4);
            box-shadow: 0 22px 68px rgba(16, 35, 38, 0.12);
            transform: translateY(-2px);
        }

        .theme-preview {
            align-items: center;
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, #dff1ef, #f7fbfa);
            display: flex;
            justify-content: center;
            overflow: hidden;
            padding: 18px;
        }

        .theme-preview img {
            height: 100%;
            object-fit: contain;
            width: 100%;
        }

        .theme-placeholder {
            align-items: center;
            background: linear-gradient(135deg, #124e4a, #0f766e);
            border-radius: 8px;
            color: var(--white);
            display: inline-flex;
            font-size: clamp(1.8rem, 4vw, 2.4rem);
            font-weight: 800;
            height: 74px;
            justify-content: center;
            width: 74px;
        }

        .theme-body {
            padding: 20px;
        }

        .theme-body h2 {
            font-size: 1.15rem;
            line-height: 1.2;
            margin: 0 0 8px;
        }

        .theme-body p {
            color: var(--muted);
            margin: 0 0 16px;
        }

        .theme-stack {
            color: var(--muted);
            display: flex;
            flex-wrap: wrap;
            font-size: 0.92rem;
            gap: 8px;
            margin: 0 0 16px;
        }

        .theme-stack span {
            background: var(--soft);
            border: 1px solid var(--line);
            border-radius: 999px;
            font-weight: 700;
            padding: 6px 10px;
        }

        .theme-link {
            color: var(--teal);
            font-weight: 750;
        }

        .empty-state {
            background: var(--white);
            border: 1px dashed var(--line);
            border-radius: 8px;
            color: var(--muted);
            padding: 28px;
        }

        @media (max-width: 767px) {
            .page-shell {
                padding: 36px 18px 56px;
            }

            .theme-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <header class="page-header">
            <p class="eyebrow">Theme Library</p>
            <h1>Website Theme Previews</h1>
            <p>Browse the available hospital website themes below. Click any preview card to open that theme in a new tab.</p>
        </header>

        <?php if ($themes === []): ?>
            <section class="empty-state">
                No theme previews were found yet. Add a theme folder with an <code>index.html</code> or <code>index.php</code> file and it will show up here automatically.
            </section>
        <?php else: ?>
            <section class="theme-grid" aria-label="Available website themes">
                <?php foreach ($themes as $theme): ?>
                    <a class="theme-card" href="<?php echo htmlspecialchars($theme['href']); ?>" target="_blank" rel="noopener noreferrer">
                        <div class="theme-preview">
                            <?php if ($theme['preview'] !== null): ?>
                                <img src="<?php echo htmlspecialchars($theme['preview']); ?>" alt="<?php echo htmlspecialchars($theme['name']); ?> preview">
                            <?php else: ?>
                                <span class="theme-placeholder"><?php echo htmlspecialchars(strtoupper(substr($theme['name'], 0, 1))); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="theme-body">
                            <h2><?php echo htmlspecialchars($theme['name']); ?></h2>
                            <p>Folder: <?php echo htmlspecialchars($theme['folder']); ?></p>
                            <?php if ($theme['stack'] !== []): ?>
                                <div class="theme-stack" aria-label="Theme tech stack">
                                    <?php foreach ($theme['stack'] as $item): ?>
                                        <span><?php echo htmlspecialchars($item); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <span class="theme-link">Open preview</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
