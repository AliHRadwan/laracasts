<?php
    $isDev = false;
    $viteSocket = @fsockopen('localhost', 5173, $errno, $errstr, 0.1);
    if ($viteSocket) {
        $isDev = true;
        fclose($viteSocket);
    }
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>

    

    <?php if ($isDev) : ?>
        <script type="module" src="http://localhost:5173/@vite/client"></script>
        <script type="module" src="http://localhost:5173/src/main.js"></script>
    <?php else: ?>
        <?php
            $manifestPath = __DIR__ . '/../../dist/.vite/manifest.json';
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $cssFile = $manifest['src/style.css']['file'];
            $jsFile = $manifest['src/main.js']['file'];
        ?>

        <link rel="stylesheet" href="/dist/<?= htmlspecialchars($cssFile) ?>">
        <script type="module" src="/dist/<?= htmlspecialchars($jsFile) ?>"></script>
    <?php endif ?>
</head>