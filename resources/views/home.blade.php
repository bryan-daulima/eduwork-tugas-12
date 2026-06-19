<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eduwork Ecommerce</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6fa; color: #2d3436; }
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 800px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 4px 12px rgba(0,0,0,.06); }
    </style>
</head>
<body>
    <header>
        <h1>Eduwork Ecommerce</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('cart') }}">Cart</a>
            <a href="{{ route('checkout') }}">Checkout</a>
        </nav>
    </header>
    <main>
        <div class="card">
            <h2>Selamat datang di Website Ecommerce</h2>
            <p>Ini adalah halaman utama proyek Laravel untuk membangun website Ecommerce.</p>
        </div>
    </main>
</body>
</html>
