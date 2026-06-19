<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Kami - Eduwork Ecommerce</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6fa; color: #2d3436; }
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 800px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; padding: 32px; border-radius: 12px; line-height: 1.7; }
    </style>
</head>
<body>
    <header>
        <h1>Tentang Kami</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </header>
    <main>
        <div class="card">
            <p>Eduwork Ecommerce adalah aplikasi belajar yang dibangun menggunakan Laravel
               sebagai bagian dari tugas pengembangan web.</p>
            <p>Halaman ini dikelola melalui <strong>PageController</strong> untuk menampilkan
               konten halaman statis seperti tentang kami dan kontak.</p>
        </div>
    </main>
</body>
</html>
