<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk - Eduwork Ecommerce</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f6fa; color: #2d3436; }
        header { background: #2f4cdd; color: #fff; padding: 24px; }
        nav a { color: #fff; margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 640px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; padding: 32px; border-radius: 12px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #dfe1ee; border-radius: 8px; font-size: 14px; box-sizing: border-box; }
        .btn { display: inline-block; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; border: none; cursor: pointer; }
        .btn-primary { background: #2f4cdd; color: #fff; }
        .btn-light { background: #eef0ff; color: #2f4cdd; }
        .alert-error { background: #ffe3e3; color: #e03131; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <header>
        <h1>Edit Produk</h1>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="{{ route('cart') }}">Cart</a>
            <a href="{{ route('checkout') }}">Checkout</a>
        </nav>
    </header>
    <main>
        <div class="card">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @method('PUT')
                @include('products._form')
            </form>
        </div>
    </main>
</body>
</html>
