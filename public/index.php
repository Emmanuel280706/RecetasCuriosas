<?php
session_start();
ob_start();

define('BASE_PATH', dirname(__DIR__));

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$baseDir = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
if (str_ends_with($baseDir, '/public') && !str_starts_with(strtolower($requestPath), strtolower($baseDir))) {
    $baseDir = substr($baseDir, 0, -strlen('/public'));
}
define('BASE_URL', $baseDir);
$base = BASE_URL;

require_once BASE_PATH . '/src/loader.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recetas Curiosas - UPEMOR</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="<?= e($base) ?>/resources/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <?php include_once BASE_PATH . '/view/static/header.php'; ?>

    <?php include_once BASE_PATH . '/view/static/navigator.php'; ?>

    <main id="inicio" class="flex-grow-1">
        <?php
        $frontController->getRoute();
        ?>
    </main>

    <?php include_once BASE_PATH . '/view/static/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="<?= e($base) ?>/resources/js/main.js"></script>
</body>
</html>
<?php
ob_end_flush();
?>
