<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak - Eduwork Ecommerce</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6fa; color: #2d3436; }
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 800px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; padding: 32px; border-radius: 12px; line-height: 1.7; }
        .row { display: flex; padding: 8px 0; }
        .row span:first-child { width: 120px; font-weight: 600; color: #636e72; }
    </style>
</head>
<body>
    <header>
        <h1>Kontak</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </header>
    <main>
        <div class="card">
            <p>Hubungi kami melalui informasi di bawah ini:</p>
            <div class="row"><span>Email</span><span>info@eduwork.test</span></div>
            <div class="row"><span>Telepon</span><span>+62 812-0000-0000</span></div>
            <div class="row"><span>Alamat</span><span>Jakarta, Indonesia</span></div>
        </div>
    </main>
</body>
</html>
