<?php
$dataFile = __DIR__ . '/data/site.json';
$site = json_decode(file_get_contents($dataFile), true);

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$company = $site['company'];
$categories = $site['categories'] ?? [];
$allProducts = [];
foreach ($categories as $category) {
    foreach (($category['products'] ?? []) as $product) {
        $allProducts[] = $product;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($company['name']) ?> | Global Wholesale Supply</title>
    <meta name="description" content="Wholesale supplier for corn, soybeans, frozen meats, seafood, oils, sugar, paper, diapers, nuts, milk powder, rice, and energy drinks.">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <header class="site-header" data-header>
        <a class="brand" href="#home">
            <img class="brand-logo" src="assets/logo.png" alt="<?= h($company['name']) ?> logo">
            <span><?= h($company['name']) ?></span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span></span><span></span><span></span>
        </button>
        <nav id="site-nav" class="site-nav">
            <a href="#about">About</a>
            <a href="#products">Products</a>
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main id="home">
        <section class="hero">
            <div class="hero-media" role="img" aria-label="Agriculture and wholesale commodity supply"></div>
            <div class="hero-content">
                <p class="eyebrow"><?= h($site['hero']['eyebrow']) ?></p>
                <h1><?= h($site['hero']['title']) ?></h1>
                <p><?= h($site['hero']['subtitle']) ?></p>
                <div class="hero-actions">
                    <a class="button primary" href="#products"><?= h($site['hero']['primaryButton']) ?></a>
                    <a class="button secondary" href="#contact"><?= h($site['hero']['secondaryButton']) ?></a>
                </div>
            </div>
        </section>

        <section id="about" class="section split">
            <div>
                <p class="section-kicker">Who we are</p>
                <h2><?= h($site['about']['title']) ?></h2>
            </div>
            <div>
                <p><?= h($site['about']['body']) ?></p>
                <dl class="company-facts">
                    <div><dt>Registration</dt><dd><?= h($company['registration']) ?></dd></div>
                    <div><dt>Location</dt><dd><?= h($company['address']) ?></dd></div>
                </dl>
            </div>
        </section>

        <section id="products" class="section products-section">
            <div class="section-heading">
                <p class="section-kicker">Products</p>
                <h2>Wholesale product categories</h2>
                <p>Browse our core supply list and send an inquiry for current availability, packing, and volume requirements.</p>
            </div>
            <div class="product-grid">
                <?php foreach ($categories as $index => $category): ?>
                    <article class="product-card product-card-clickable"
                        tabindex="0"
                        role="button"
                        aria-label="View details for <?= h($category['name']) ?>"
                        data-product-card
                        data-title="<?= h($category['name']) ?>"
                        data-image="<?= h($category['image'] ?? '') ?>"
                        data-products="<?= h(json_encode($category['products'] ?? [])) ?>">
                        <?php if (!empty($category['image'])): ?>
                            <img src="<?= h($category['image']) ?>" alt="<?= h($category['name']) ?>">
                        <?php endif; ?>
                        <div class="product-card-body">
                            <h3><?= h($category['name']) ?></h3>
                            <ul>
                                <?php foreach (($category['products'] ?? []) as $item): ?>
                                    <li><?= h($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <span class="card-action">View details</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section promise">
            <div>
                <p class="section-kicker">How we work</p>
                <h2>Clear sourcing. Responsive communication. Practical supply support.</h2>
            </div>
            <div class="promise-list">
                <span>Bulk inquiries</span>
                <span>Export-ready coordination</span>
                <span>Multi-category sourcing</span>
                <span>Buyer-focused service</span>
            </div>
        </section>

        <section id="contact" class="section contact-section">
            <div class="contact-panel">
                <p class="section-kicker">Contact</p>
                <h2>Request product information</h2>
                <form class="contact-form" action="submit.php" method="post">
                    <label>Name <input name="name" required></label>
                    <label>Email <input name="email" type="email" required></label>
                    <label>Product interest <input name="product" list="product-list" required></label>
                    <datalist id="product-list">
                        <?php foreach ($allProducts as $product): ?>
                            <option value="<?= h($product) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <label>Message <textarea name="message" rows="5" required></textarea></label>
                    <button class="button primary" type="submit">Send inquiry</button>
                </form>
            </div>
            <aside class="contact-details">
                <h3><?= h($company['name']) ?></h3>
                <p>Reg. No. <?= h($company['registration']) ?></p>
                <p><?= h($company['address']) ?></p>
                <p><a href="mailto:<?= h($company['email']) ?>"><?= h($company['email']) ?></a></p>
                <p><a href="tel:<?= h($company['phone']) ?>"><?= h($company['phone']) ?></a></p>
                <div class="map-frame">
                    <iframe
                        title="Map location for <?= h($company['name']) ?>"
                        src="https://www.google.com/maps?q=1450%20Ala%20Moana%20Blvd%2C%20Honolulu%2C%20HI%2096814&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="hours">
                    <h4>Hours</h4>
                    <?php foreach ($site['hours'] as $hour): ?>
                        <p><?= h($hour) ?></p>
                    <?php endforeach; ?>
                </div>
            </aside>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand footer-logo" href="#home">
                    <img class="brand-logo" src="assets/logo.png" alt="<?= h($company['name']) ?> logo">
                    <span><?= h($company['name']) ?></span>
                </a>
                <p>Wholesale sourcing and supply support for agricultural commodities, frozen foods, oils, paper, baby care products, nuts, dairy, rice, and beverages.</p>
                <p class="footer-reg">Reg. No. <?= h($company['registration']) ?></p>
            </div>
            <div>
                <h3>Quick links</h3>
                <nav class="footer-links" aria-label="Footer navigation">
                    <a href="#about">About</a>
                    <a href="#products">Products</a>
                    <a href="#contact">Contact</a>
                </nav>
            </div>
            <div>
                <h3>Products</h3>
                <ul class="footer-list">
                    <?php foreach ($categories as $category): ?>
                        <li><?= h($category['name']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h3>Contact</h3>
                <address>
                    <?= h($company['address']) ?><br>
                    <a href="mailto:<?= h($company['email']) ?>"><?= h($company['email']) ?></a><br>
                    <a href="tel:<?= h($company['phone']) ?>"><?= h($company['phone']) ?></a>
                </address>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= h($company['name']) ?>. All rights reserved.</p>
             <div>
            <h4>Developed By <a id="dev" " href="https://devluma.netlify.app/">Devluma</a></h4>
        </div>
            <a href="#home">Back to top</a>
        </div>
    </footer>
    <div class="product-modal" data-product-modal hidden>
        <div class="product-modal-backdrop" data-close-modal></div>
        <section class="product-modal-panel" role="dialog" aria-modal="true" aria-labelledby="product-modal-title">
            <button class="modal-close" type="button" aria-label="Close product details" data-close-modal>&times;</button>
            <img class="product-modal-image" data-modal-image alt="">
            <div class="product-modal-content">
                <p class="section-kicker">Product details</p>
                <h2 id="product-modal-title" data-modal-title></h2>
                <p>Available products in this category. Contact us for current stock, packing options, and wholesale quantities.</p>
                <ul class="modal-product-list" data-modal-products></ul>
                <a class="button primary" href="#contact" data-close-modal>Send inquiry</a>
            </div>
        </section>
    </div>
    <script src="assets/app.js"></script>
</body>
</html>
