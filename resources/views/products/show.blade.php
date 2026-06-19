<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - Eduwork Ecommerce</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6fa; color: #2d3436; }
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 640px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; padding: 32px; border-radius: 12px; }
        .row { display: flex; padding: 10px 0; border-bottom: 1px solid #eee; }
        .row span:first-child { width: 140px; font-weight: 600; color: #636e72; }
        img { max-width: 100%; border-radius: 8px; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }
        .btn-primary { background: #2f4cdd; color: #fff; }
        .btn-light { background: #eef0ff; color: #2f4cdd; }
        .actions { margin-top: 24px; display: flex; gap: 8px; }
    </style>
</head>
<body>
    <header>
        <h1>Detail Produk</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('cart') }}">Cart</a>
            <a href="{{ route('checkout') }}">Checkout</a>
        </nav>
    </header>
    <main>
        <div class="card">
            @if ($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
            @endif

            <div class="row"><span>Nama</span><span>{{ $product->name }}</span></div>
            <div class="row"><span>Harga</span><span>Rp {{ number_format($product->price, 0, ',', '.') }}</span></div>
            <div class="row"><span>Stok</span><span>{{ $product->stock }}</span></div>
            <div class="row"><span>Deskripsi</span><span>{{ $product->description ?: '-' }}</span></div>

            <div class="actions">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('products.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </main>
</body>
</html>
