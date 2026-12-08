<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopTec | Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="shop-page">
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="ShopTec home">
            <span class="brand-mark">S</span>
            <span>ShopTec</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="active" href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('welcome') }}">Welcome</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow">Technology, made simple</span>
                <h1>Upgrade your everyday tech.</h1>
                <p>Discover carefully selected products for work, play, and everything in between.</p>
                <a class="primary-button" href="{{ route('products.index') }}">Shop products</a>
            </div>
            <div class="hero-panel" aria-label="Featured product">
                <span class="hero-badge">Featured</span>
                <div class="hero-device">ST</div>
                <h2>Studio Essentials</h2>
                <p>Powerful tools for your best setup.</p>
            </div>
        </section>
    </main>
</body>
</html>