<?php
session_start();
if (empty($_SESSION['admin'])) {
    http_response_code(403);
    exit('Forbidden');
}

$dataFile = __DIR__ . '/data/site.json';
$current = json_decode(file_get_contents($dataFile), true);
$categories = [];

foreach (($_POST['categories'] ?? []) as $category) {
    $name = trim($category['name'] ?? '');
    $image = trim($category['image'] ?? '');
    $products = array_values(array_filter(array_map('trim', preg_split('/\R/', $category['products'] ?? ''))));

    if ($name !== '' && $products) {
        $categories[] = [
            'name' => $name,
            'image' => $image,
            'products' => $products
        ];
    }
}

$updated = [
    'admin_password' => trim($_POST['admin_password'] ?? $current['admin_password']),
    'company' => $current['company'],
    'hero' => $current['hero'],
    'about' => $current['about'],
    'categories' => $categories,
    'hours' => $current['hours']
];

file_put_contents($dataFile, json_encode($updated, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
header('Location: admin.php?saved=1');
