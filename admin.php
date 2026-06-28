<?php
session_start();
$dataFile = __DIR__ . '/data/site.json';
$submissionFile = __DIR__ . '/data/submissions.json';
$site = json_decode(file_get_contents($dataFile), true);
$error = '';

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_password'])) {
    if ($_POST['login_password'] === $site['admin_password']) {
        $_SESSION['admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $error = 'Wrong password.';
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$isAdmin = !empty($_SESSION['admin']);
$submissions = file_exists($submissionFile) ? json_decode(file_get_contents($submissionFile), true) : [];
$categories = $site['categories'] ?? [];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | <?= h($site['company']['name']) ?></title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="admin-body">
    <main class="admin-shell">
        <?php if (!$isAdmin): ?>
            <section class="login-box">
                <h1>Admin login</h1>
                <p>Manage product categories, product images, products, and inquiries.</p>
                <?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
                <form method="post">
                    <label>Password <input type="password" name="login_password" required autofocus></label>
                    <button class="button primary" type="submit">Login</button>
                </form>
                <p class="small">Default password: admin123</p>
            </section>
        <?php else: ?>
            <header class="admin-top">
                <div>
                    <p class="section-kicker">Admin panel</p>
                    <h1><?= h($site['company']['name']) ?></h1>
                </div>
                <nav>
                    <a class="button secondary" href="index.php">View site</a>
                    <a class="button secondary" href="?logout=1">Logout</a>
                </nav>
            </header>

            <form class="admin-grid" action="save.php" method="post">
                <section class="admin-card wide">
                    <div class="admin-section-head">
                        <div>
                            <h2>Product Categories</h2>
                            <p class="small">Add categories, set one image URL for each category, and enter one product per line.</p>
                        </div>
                        <button class="button secondary" type="button" data-add-category>Add category</button>
                    </div>
                    <label>Admin password <input name="admin_password" value="<?= h($site['admin_password']) ?>" required></label>
                    <div class="category-editor" data-category-editor>
                        <?php foreach ($categories as $index => $category): ?>
                            <article class="category-row" data-category-row>
                                <div class="category-row-top">
                                    <h3>Category</h3>
                                    <button class="button secondary" type="button" data-remove-category>Remove</button>
                                </div>
                                <label>Category name <input name="categories[<?= $index ?>][name]" value="<?= h($category['name'] ?? '') ?>" required></label>
                                <label>Product image URL <input name="categories[<?= $index ?>][image]" value="<?= h($category['image'] ?? '') ?>" placeholder="https://example.com/product-photo.jpg"></label>
                                <?php if (!empty($category['image'])): ?>
                                    <img class="admin-image-preview" src="<?= h($category['image']) ?>" alt="">
                                <?php endif; ?>
                                <label>Products <textarea name="categories[<?= $index ?>][products]" rows="6" required><?= h(implode("\n", $category['products'] ?? [])) ?></textarea></label>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <button class="button primary" type="submit">Save changes</button>
                </section>
            </form>

            <section class="admin-card submissions">
                <h2>Inquiries</h2>
                <?php if (!$submissions): ?>
                    <p>No inquiries yet.</p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Product</th><th>Message</th></tr></thead>
                            <tbody>
                            <?php foreach (array_reverse($submissions) as $item): ?>
                                <tr>
                                    <td><?= h($item['date']) ?></td>
                                    <td><?= h($item['name']) ?></td>
                                    <td><?= h($item['email']) ?></td>
                                    <td><?= h($item['product']) ?></td>
                                    <td><?= h($item['message']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
    <template id="category-template">
        <article class="category-row" data-category-row>
            <div class="category-row-top">
                <h3>Category</h3>
                <button class="button secondary" type="button" data-remove-category>Remove</button>
            </div>
            <label>Category name <input data-field="name" required></label>
            <label>Product image URL <input data-field="image" placeholder="https://example.com/product-photo.jpg"></label>
            <label>Products <textarea data-field="products" rows="6" required></textarea></label>
        </article>
    </template>
    <script src="assets/app.js"></script>
</body>
</html>
