<?php
// Простой каталог на PHP 8.2, берёт данные из products.json
// Запуск: php -S localhost:8000

declare(strict_types=1);

function loadProducts(string $path = __DIR__ . '/products.json'): array
{
    if (!file_exists($path)) {
        return [];
    }
    $json = file_get_contents($path);
    $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    return is_array($data) ? $data : [];
}

$products = loadProducts();

// Простая маршрутизация: ?id=<id> — страница товара, иначе список
$id = isset($_GET['id']) ? (string) $_GET['id'] : null;
$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

function esc(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE); }

if ($id !== null) {
    $found = null;
    foreach ($products as $p) {
        if ((string)$p['id'] === $id) { $found = $p; break; }
    }
    ?>
    <!doctype html>
    <html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?php echo $found ? esc($found['name']) : 'Товар не найден'; ?></title>
        <link rel="stylesheet" href="/style.css">
    </head>
    <body>
    <main class="container">
        <a class="back" href="/">← Назад в каталог</a>
        <?php if (!$found): ?>
            <h1>Товар не найден</h1>
        <?php else: ?>
            <div class="product-detail">
                <img class="product-image" src="<?php echo esc($found['image']); ?>" alt="<?php echo esc($found['name']); ?>">
                <div class="product-meta">
                    <h1><?php echo esc($found['name']); ?></h1>
                    <p class="price"><?php echo esc((string)$found['price']); ?> ₽</p>
                    <p><?php echo nl2br(esc($found['description'] ?? '')); ?></p>
                    <p class="sku">Артикул: <?php echo esc((string)($found['sku'] ?? '—')); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </main>
    </body>
    </html>
    <?php
    exit;
}

// Фильтрация по поиску
if ($q !== '') {
    $products = array_filter($products, function ($p) use ($q) {
        $hay = strtolower(($p['name'] ?? '') . ' ' . ($p['description'] ?? '') . ' ' . ($p['category'] ?? ''));
        return str_contains($hay, strtolower($q));
    });
}

?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Каталог продуктов</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<main class="container">
    <h1>Каталог продуктов</h1>
    <form method="get" class="search-form">
        <input type="search" name="q" value="<?php echo esc($q); ?>" placeholder="Поиск по названию или описанию">
        <button type="submit">Найти</button>
        <?php if ($q !== ''): ?> <a class="clear" href="/">Сбросить</a><?php endif; ?>
    </form>

    <div class="grid">
        <?php if (empty($products)): ?>
            <p>Ничего не найдено.</p>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <article class="card">
                    <a href="?id=<?php echo urlencode((string)$p['id']); ?>">
                        <img src="<?php echo esc($p['image']); ?>" alt="<?php echo esc($p['name']); ?>">
                        <h2><?php echo esc($p['name']); ?></h2>
                    </a>
                    <p class="price"><?php echo esc((string)$p['price']); ?> ₽</p>
                    <p class="category"><?php echo esc($p['category'] ?? ''); ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</main>
</body>
</html>
