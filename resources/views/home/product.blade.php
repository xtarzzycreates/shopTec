<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopTec | Products</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="shop-page">
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="ShopTec home">
            <span class="brand-mark">S</span>
            <span>ShopTec</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="{{ route('home') }}">Home</a>
            <a class="active" href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('welcome') }}">Welcome</a>
        </nav>
    </header>

    <main class="products-page">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Shop the collection</span>
                <h1>Featured products</h1>
            </div>
        </div>

        <section class="product-grid" aria-label="Products">
            <article class="product-card">
                <div class="product-image image-blue"><span>⌨</span></div>
                <div class="product-info">
                    <span class="category">Workspace</span>
                    <h2>Mechanical Keyboard</h2>
                    <p>Precision typing with a quiet, responsive feel.</p>
                    <strong>$129</strong>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image image-orange"><span>◉</span></div>
                <div class="product-info">
                    <span class="category">Audio</span>
                    <h2>Wireless Headphones</h2>
                    <p>Immersive sound and all-day comfort.</p>
                    <strong>$199</strong>
                </div>
            </article>
            <article class="product-card">
                <div class="product-image image-green"><span>▣</span></div>
                <div class="product-info">
                    <span class="category">Mobile</span>
                    <h2>Smart Watch</h2>
                    <p>Stay focused with useful everyday insights.</p>
                    <strong>$249</strong>
                </div>
            </article>
        </section>
    </main>
</body>
</html>